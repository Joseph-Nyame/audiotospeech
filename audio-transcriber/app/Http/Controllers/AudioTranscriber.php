<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Codewithkyrian\Whisper\Whisper;
use function Codewithkyrian\Whisper\readAudio;
use function Codewithkyrian\Whisper\toTimestamp;

class AudioTranscriber extends Controller
{
    public function index()
    {
        return view('transcriber');
    }

    public function transcribe(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav|max:10240', // Max 10MB
        ]);

        // Store the uploaded audio file
        $audioFile = $request->file('audio');
        $fileName = time() . '_' . $audioFile->getClientOriginalName();
        $path = $audioFile->storeAs('uploads', $fileName, 'public');

        // Transcribe using Whisper.php
        $transcribedText = $this->transcribeAudio(Storage::disk('public')->path($path));

        // Return view with transcription and audio path
        return view('transcriber', [
            'transcription' => $transcribedText,
            'audioPath' => Storage::url($path),
        ]);
    }

    private function transcribeAudio($filePath)
    {
        try {
            // Initialize Whisper model (downloads model to storage/app/models on first run)
            $whisper = Whisper::fromPretrained('tiny.en', baseDir: storage_path('app/models'));

            // Read and process audio
            $audio = readAudio($filePath);

            // Transcribe audio with 4 threads
            $segments = $whisper->transcribe($audio, 4);

            // Format transcribed segments
            $transcription = '';
            foreach ($segments as $segment) {
                $transcription .= toTimestamp($segment->startTimestamp) . ': ' . $segment->text . "\n";
            }

            return $transcription;
        } catch (\Exception $e) {
            // Handle errors (e.g., model download failure, invalid audio)
            return 'Error during transcription: ' . $e->getMessage();
        }
    }
}
