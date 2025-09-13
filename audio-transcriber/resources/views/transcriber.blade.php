<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audio to Text Transcriber</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Audio to Text Transcriber</h1>

        <form action="{{ route('transcribe') }}" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
            <div class="mb-3">
                <label for="audio" class="form-label">Upload Audio File (MP3 or WAV)</label>
                <input type="file" name="audio" id="audio" class="form-control" accept=".mp3,.wav" required>
            </div>
            <button type="submit" class="btn btn-primary">Transcribe</button>
        </form>

        @if(isset($transcription))
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Transcription Result</h5>
                    <pre class="card-text">{{ $transcription }}</pre>
                    @if(isset($audioPath))
                        <audio controls class="w-100">
                            <source src="{{ $audioPath }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    @endif
                </div>
            </div>
        @endif
    </div>
</body>
</html>
