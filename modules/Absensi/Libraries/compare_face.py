# FIle ini berlokasi di: modules/Absensi/Libraries/compare_face.py

import face_recognition, sys, json

foto_db = face_recognition.load_image_file(sys.argv[1])
foto_selfie = face_recognition.load_image_file(sys.argv[2])

enc_db = face_recognition.face_encodings(foto_db)
enc_selfie = face_recognition.face_encodings(foto_selfie)

if len(enc_db) == 0 or len(enc_selfie) == 0:
    print(json.dumps({"match": False, "reason": "no_face"}))
    exit()

distance = face_recognition.face_distance([enc_db[0]], enc_selfie[0])[0]
match = distance < 0.55

print(json.dumps({
    "match": bool(match),
    "distance": float(distance)
}))
