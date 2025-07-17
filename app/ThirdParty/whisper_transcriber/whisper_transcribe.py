import sys
import whisper

def transcribe(audio_path):
    model = whisper.load_model("base")  # Bisa juga 'small', 'medium', atau 'large'
    #result = model.transcribe(audio_path)
    result = model.transcribe(audio_path, language="Indonesian")
    
    return result['text']

if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("Usage: python whisper_transcribe.py <audio_file_path>")
        sys.exit(1)
    
    audio_file = sys.argv[1]
    print(transcribe(audio_file))
