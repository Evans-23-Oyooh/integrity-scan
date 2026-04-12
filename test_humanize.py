import requests
import json

# Test text
text = """Rising to 5,199 meters, Mount Kenya is Africa's second-highest mountain after Mount Kilimanjaro."""

# Call the humanize endpoint
response = requests.post(
    'https://integrity-scan.onrender.com/humanize',
    json={
        'text': text,
        'mode': 'standard',
        'intensity': 'moderate'
    }
)

print("Status Code:", response.status_code)
print("\nResponse:")
print(json.dumps(response.json(), indent=2))

print("\n\nOriginal:")
print(text)
print("\n\nHumanized:")
print(response.json()['humanized'])
