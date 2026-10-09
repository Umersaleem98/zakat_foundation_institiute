<?php
namespace App\Http\Controllers\Home;
use App\Http\Controllers\Controller;
use App\Services\WebsiteChatbot;
use Illuminate\Http\Request;
class ChatbotController extends Controller {
    public function __invoke(Request $request, WebsiteChatbot $chatbot) {
        $data = $request->validate(['message'=>['required','string','max:1000']]);
        return response()->json($chatbot->answer(trim($data['message'])))->header('Cache-Control','no-store');
    }
}
