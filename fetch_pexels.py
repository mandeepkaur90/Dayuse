import re
import requests
import json

queries = {
    "pool_guy": "man pool sunglasses",
    "beach": "beach resort",
    "towel_girls": "women towels bed",
    "dark_room": "dark hotel room",
    "jacuzzi_couple": "couple jacuzzi",
    "rose_petals": "woman bed rose petals",
    "balcony": "hotel balcony",
    "selfie_couple": "couple selfie bathrobe",
    "balcony_view": "balcony view city"
}

results = {}
headers = {'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'}

for key, query in queries.items():
    print(f"Searching {key}...")
    try:
        url = f"https://www.pexels.com/search/{query.replace(' ', '%20')}/"
        resp = requests.get(url, headers=headers)
        # Find pexels image urls like https://images.pexels.com/photos/12345/pexels-photo-12345.jpeg
        matches = re.findall(r'https://images\.pexels\.com/photos/[0-9]+/[a-zA-Z0-9\-]+\.jpeg', resp.text)
        if matches:
            results[key] = matches[0] + "?auto=compress&cs=tinysrgb&w=400"
        else:
            results[key] = None
    except Exception as e:
        results[key] = None

with open('pexels_results.json', 'w') as f:
    json.dump(results, f, indent=4)
