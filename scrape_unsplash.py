import re
import requests
import json

queries = {
    "pool_guy": "man in pool sunglasses",
    "beach": "beach resort pool",
    "towel_girls": "two women towels head sunglasses",
    "jacuzzi_couple": "couple jacuzzi",
    "rose_petals": "woman bed rose petals",
    "balcony": "hotel balcony flowers view",
    "selfie_couple": "couple taking selfie bathrobes",
    "balcony_view": "balcony view city"
}

results = {}
for key, query in queries.items():
    print(f"Searching {key}...")
    try:
        url = f"https://unsplash.com/s/photos/{query.replace(' ', '-')}"
        resp = requests.get(url)
        html = resp.text
        # Find the first image url in the page
        matches = re.findall(r'https://images\.unsplash\.com/photo-[a-zA-Z0-9\-]+\?ixlib=rb-[a-zA-Z0-9.\-]+&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=400', html)
        if matches:
            results[key] = matches[0].replace('&amp;', '&')
        else:
            results[key] = None
    except Exception as e:
        results[key] = None

with open('unsplash_results.json', 'w') as f:
    json.dump(results, f, indent=4)
