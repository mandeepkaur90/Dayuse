import urllib.request
import json
import ssl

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
ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

for key, query in queries.items():
    print(f"Fetching {key}...")
    try:
        url = f"https://unsplash.com/napi/search/photos?query={query.replace(' ', '+')}&per_page=1"
        req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
        response = urllib.request.urlopen(req, context=ctx)
        data = json.loads(response.read().decode('utf-8'))
        if data['results']:
            results[key] = data['results'][0]['id']
        else:
            results[key] = None
    except Exception as e:
        print(f"Error for {key}: {e}")
        results[key] = None

with open('unsplash_ids.json', 'w') as f:
    json.dump(results, f, indent=4)
