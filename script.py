#!/usr/bin/env python3
# json_to_sqlite.py
import json, sqlite3, sys
from datetime import datetime

if len(sys.argv) < 3:
    print("Usage: python3 json_to_sqlite.py input.json database.db")
    sys.exit(1)

input_file = sys.argv[1]
db_file = sys.argv[2]
now = datetime.now().strftime("%Y-%m-%d %H:%M:%S")

with open(input_file, 'r', encoding='utf-8') as f:
    data = json.load(f)

# flatten JSON lists
items = []
if isinstance(data, dict):
    for v in data.values():
        if isinstance(v, list):
            items.extend(v)
elif isinstance(data, list):
    items = data
else:
    print("Format JSON non supporté")
    sys.exit(1)

conn = sqlite3.connect(db_file)
cur = conn.cursor()

# create table if not exists
cur.execute("""
CREATE TABLE IF NOT EXISTS medicaments (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    nom VARCHAR NOT NULL,
    description TEXT,
    forme VARCHAR,
    dosage VARCHAR,
    created_at DATETIME,
    updated_at DATETIME
);
""")
conn.commit()

inserted = 0
skipped = 0
errors = 0

def build_description(m):
    parts = []
    lab = m.get('lab', {}).get('name') if isinstance(m.get('lab'), dict) else ''
    if lab: parts.append(f"Lab: {lab}")
    pharm = m.get('class', {}).get('pharmacological') if isinstance(m.get('class'), dict) else ''
    therap = m.get('class', {}).get('therapeutic') if isinstance(m.get('class'), dict) else ''
    if pharm or therap:
        parts.append(f"Class: {pharm or ''} / {therap or ''}".strip())
    if m.get('link'): parts.append(f"Link: {m.get('link')}")
    if m.get('notice'): parts.append(f"Notice: {m.get('notice')}")
    if m.get('commercial_name'): parts.append(f"Commercial: {m.get('commercial_name')}")
    if m.get('dci'): parts.append(f"DCI: {m.get('dci')}")
    if m.get('conditioning'): parts.append(f"Conditioning: {m.get('conditioning')}")
    return " | ".join([p for p in parts if p])

# optional: avoid duplicates by nom (cheap check)
for m in items:
    try:
        nom = (m.get('name') or '').strip()
        if not nom:
            skipped += 1
            continue
        # check exists
        cur.execute("SELECT id FROM medicaments WHERE nom = ?", (nom,))
        if cur.fetchone():
            # skip or update? here skip
            skipped += 1
            continue

        description = build_description(m)
        forme = (m.get('form') or '').strip()
        dosage = (m.get('dosage') or '').strip()

        cur.execute("""
            INSERT INTO medicaments (nom, description, forme, dosage, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?)
        """, (nom, description, forme, dosage, now, now))
        inserted += 1
    except Exception as e:
        print("Erreur insertion:", e, "pour:", m.get('name'))
        errors += 1

conn.commit()
conn.close()

print(f"Terminé. insérés: {inserted}, ignorés (doublons/vides): {skipped}, erreurs: {errors}")
