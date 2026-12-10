
import pandas as pd
import mysql.connector
from sklearn.ensemble import IsolationForest

try:
    # 1. Connect to database
    connection = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="graduate_credential_db"
    )

    print("MySQL Database Connected Successfully!")

    # 2. Read verification logs
    cursor = connection.cursor(dictionary=True)

    cursor.execute("""
        SELECT id, verification_status, ip_address, verified_at
        FROM verification_logs
        ORDER BY verified_at
    """)

    logs = cursor.fetchall()

    df = pd.DataFrame(logs)

    print("\nTotal Verification Records:", len(df))

    if len(df) < 10:
        print("Not enough records for AI analysis.")

    else:
        # 3. Prepare data
        df["verified_at"] = pd.to_datetime(df["verified_at"])

        df["access_hour"] = df["verified_at"].dt.hour

        df["failed_attempt"] = (
            df["verification_status"] == "FAILED"
        ).astype(int)

        df["attempts_per_ip"] = (
            df.groupby("ip_address")["id"].transform("count")
        )

        df["failed_attempts_per_ip"] = (
            df.groupby("ip_address")["failed_attempt"].transform("sum")
        )

        features = df[
            [
                "access_hour",
                "failed_attempt",
                "attempts_per_ip",
                "failed_attempts_per_ip"
            ]
        ]

        # 4. Train AI model
        model = IsolationForest(
            contamination=0.1,
            random_state=42
        )

        model.fit(features)

        df["prediction"] = model.predict(features)
        df["anomaly_score"] = model.decision_function(features)

        print("\n===== AI ANALYSIS RESULTS =====")

        # 5. Save suspicious activities
        for _, row in df.iterrows():

            if row["prediction"] == -1:

                print(f"Log ID {row['id']}: SUSPICIOUS ACTIVITY")

                cursor.execute(
                    "SELECT id FROM ai_alerts WHERE verification_log_id = %s",
                    (int(row["id"]),)
                )

                existing_alert = cursor.fetchone()

                if existing_alert is None:

                    risk_level = (
                        "HIGH" if row["failed_attempt"] == 1
                        else "MEDIUM"
                    )

                    description = (
                        "AI detected unusual verification activity."
                    )

                    cursor.execute("""
                        INSERT INTO ai_alerts
                        (verification_log_id, anomaly_score,
                         alert_type, description, risk_level)
                        VALUES (%s, %s, %s, %s, %s)
                    """, (
                        int(row["id"]),
                        float(row["anomaly_score"]),
                        "SUSPICIOUS_VERIFICATION",
                        description,
                        risk_level
                    ))

                    print("AI Alert Saved Successfully!")

                else:
                    print("Alert already exists.")

            else:
                print(f"Log ID {row['id']}: NORMAL ACTIVITY")

        connection.commit()

        print("\nAI Analysis Completed!")

    cursor.close()
    connection.close()

except Exception as error:
    print("Error:", error)
