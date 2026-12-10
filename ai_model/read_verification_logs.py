
import mysql.connector

try:
    connection = mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="graduate_credential_db"
    )

    cursor = connection.cursor(dictionary=True)

    cursor.execute("""
        SELECT
            id,
            credential_id,
            verification_method,
            verification_status,
            verified_at
        FROM verification_logs
    """)

    logs = cursor.fetchall()

    print("===== VERIFICATION LOGS =====")

    for log in logs:
        print(log)

    print("\nTotal Records:", len(logs))

    cursor.close()
    connection.close()

except mysql.connector.Error as error:
    print("Error:", error)
