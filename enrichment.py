import mysql.connector
import time
import re
from serpapi import GoogleSearch

# API Key SerpAPI
SERPAPI_KEY = "f5c00b5ba58cea7de4380e5ef4867bb145abf267ab202d35637219383da95821"

# Koneksi database
try:
    db = mysql.connector.connect(
        host="127.0.0.1",
        user="root",
        password="",
        database="sistem_alumni"
    )
    cursor = db.cursor(dictionary=True)
except Exception as e:
    print(f"Gagal koneksi database: {e}")
    exit()

def cari_alumni(nama, prodi="", fakultas=""):
    hasil = {
        "linkedin_url": None, "instagram_url": None, "facebook_url": None,
        "tiktok_url": None, "email": None, "tempat_kerja": None, "posisi_jabatan": None,
    }

    # Query 1: Cari sosmed
    try:
        params = {
            "q": f'"{nama}" {prodi} linkedin OR instagram OR facebook OR tiktok',
            "api_key": SERPAPI_KEY,
            "num": 5, # Dikurangi ke 5 supaya respon lebih ringan/cepat
            "hl": "id", "gl": "id"
        }
        search = GoogleSearch(params)
        results = search.get_dict()

        # Validasi jika respon API error atau kosong
        if "error" in results:
            print(f" [API Error: {results['error']}]", end="")
        else:
            for r in results.get("organic_results", []):
                link = r.get("link", "")
                snippet = r.get("snippet", "")

                if 'linkedin.com/in/' in link and not hasil['linkedin_url']:
                    hasil['linkedin_url'] = link
                if 'instagram.com/' in link and not hasil['instagram_url']:
                    if not any(x in link for x in ['/p/', '/explore', '/reel']):
                        hasil['instagram_url'] = link
                if 'facebook.com/' in link and not hasil['facebook_url']:
                    if not any(x in link for x in ['/photo', '/video', '/watch']):
                        hasil['facebook_url'] = link
                if 'tiktok.com/@' in link and not hasil['tiktok_url']:
                    hasil['tiktok_url'] = link

                if not hasil['email']:
                    email_match = re.search(r'[\w.+-]+@[\w-]+\.[a-zA-Z]{2,}', snippet)
                    if email_match:
                        hasil['email'] = email_match.group()

    except Exception as e:
        print(f" [Skip Sosmed: Respon tidak valid]", end="")

    time.sleep(1) # Jeda singkat antar query internal

    # Query 2: Cari pekerjaan
    try:
        params2 = {
            "q": f'"{nama}" {fakultas} bekerja OR perusahaan OR jabatan',
            "api_key": SERPAPI_KEY,
            "num": 5,
            "hl": "id", "gl": "id"
        }
        search2 = GoogleSearch(params2)
        results2 = search2.get_dict()

        if "organic_results" in results2:
            for r in results2.get("organic_results", []):
                snippet = r.get("snippet", "")
                title = r.get("title", "")

                if 'linkedin.com' in r.get("link", ""):
                    if not hasil['tempat_kerja'] and ('·' in snippet or 'at ' in snippet.lower()):
                        parts = snippet.split('·')
                        if len(parts) > 1:
                            hasil['tempat_kerja'] = parts[1].strip()[:100]
                    if not hasil['posisi_jabatan']:
                        hasil['posisi_jabatan'] = title.split('|')[0].strip()[:100]

    except Exception as e:
        print(f" [Skip Kerja: Respon tidak valid]", end="")

    return hasil

def simpan_enrichment(alumni_id, hasil):
    try:
        cursor.execute("""
            INSERT INTO alumni_enrichment 
            (alumni_id, linkedin_url, instagram_url, facebook_url, tiktok_url,
             email, tempat_kerja, posisi_jabatan, sumber_data, status_verifikasi, enriched_at)
            VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, NOW())
        """, (
            alumni_id, hasil.get('linkedin_url'), hasil.get('instagram_url'),
            hasil.get('facebook_url'), hasil.get('tiktok_url'), hasil.get('email'),
            hasil.get('tempat_kerja'), hasil.get('posisi_jabatan'), 'serpapi', 'belum'
        ))
        db.commit()
    except Exception as e:
        print(f" Error simpan: {e}")
        db.rollback()

def proses_alumni(limit=50):
    cursor.execute("""
        SELECT a.id, a.nama_lengkap, a.program_studi, a.fakultas 
        FROM alumni a
        LEFT JOIN alumni_enrichment ae ON a.id = ae.alumni_id
        WHERE ae.id IS NULL
        LIMIT %s
    """, (limit,))
    data = cursor.fetchall()

    total = len(data)
    if total == 0:
        print("Semua alumni sudah diproses!")
        return

    print(f"Memproses {total} alumni...")
    ditemukan = 0

    for i, alumni in enumerate(data, 1):
        nama = alumni['nama_lengkap']
        print(f"[{i}/{total}] {nama}...", end=" ", flush=True)

        try:
            hasil = cari_alumni(
                nama,
                alumni['program_studi'] or "",
                alumni['fakultas'] or ""
            )

            ada_data = any(v for v in hasil.values() if v)
            if ada_data:
                ditemukan += 1
                fields = [k for k, v in hasil.items() if v]
                print(f"DITEMUKAN! {fields}")
            else:
                print("tidak ada")

            simpan_enrichment(alumni['id'], hasil)

        except Exception as e:
            print(f"Gagal total pada data ini: {e}")

        # Jeda 3 detik antar alumni supaya IP tidak diblokir Google
        time.sleep(3)

        if i % 10 == 0:
            print(f"\n--- Progress: {i}/{total} | Ditemukan: {ditemukan} ---\n")

    print(f"\n=== SELESAI ===")
    print(f"Total Ditemukan: {ditemukan}/{total}")

if __name__ == "__main__":
    proses_alumni(limit=245)