
import pandas as pd
from sklearn.ensemble import IsolationForest

# Sample access data
data = {
    "failed_attempts": [0, 0, 1, 0, 1, 2, 0, 8, 9, 10],
    "access_hour": [8, 9, 10, 11, 12, 14, 15, 2, 3, 1],
    "attempts_per_hour": [1, 2, 1, 1, 2, 1, 2, 15, 18, 20]
}

# Convert data into a DataFrame
df = pd.DataFrame(data)

# Create AI model
model = IsolationForest(
    contamination=0.2,
    random_state=42
)

# Train the model
model.fit(df)

# Predict suspicious activities
df["prediction"] = model.predict(df)

# Display results
for index, row in df.iterrows():
    if row["prediction"] == -1:
        print(f"Record {index + 1}: SUSPICIOUS ACTIVITY")
    else:
        print(f"Record {index + 1}: NORMAL ACTIVITY")

print("\nAI Analysis Completed!")
