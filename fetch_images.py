import json
from duckduckgo_search import DDGS

queries = {
    "pool_guy": "man in pool sunglasses looking up",
    "beach": "beach resort pool dayuse",
    "towel_girls": "two women in bed with towels on head and sunglasses",
    "jacuzzi_couple": "couple in jacuzzi looking at each other",
    "rose_petals": "woman laying on bed with rose petals",
    "balcony": "hotel balcony with flowers view",
    "selfie_couple": "couple taking selfie in bathrobes dayuse",
    "balcony_view": "balcony view over city"
}

results = {}
with DDGS() as ddgs:
    for key, query in queries.items():
        print(f"Searching for {key}...")
        try:
            # We just need 1 good image
            search_results = list(ddgs.images(query, max_results=1))
            if search_results:
                results[key] = search_results[0]['image']
            else:
                results[key] = None
        except Exception as e:
            print(f"Error for {key}: {e}")
            results[key] = None

with open('images_found.json', 'w') as f:
    json.dump(results, f, indent=4)
