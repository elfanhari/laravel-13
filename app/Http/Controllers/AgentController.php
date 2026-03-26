<?php

namespace App\Http\Controllers;

use App\Ai\Agents\Project;
use App\Ai\Agents\SalesAssistant;
use Illuminate\Http\Request;

class AgentController extends Controller
{
  public $model;

  public function __construct()
  {
    $this->model = 'gemini-2.5-flash';
  }

  public function callAgent(Request $request)
  {
    $validated = $request->validate([
      'prompt' => 'required|string|max:255',
    ]);

    $response = SalesAssistant::make(auth()->user())
      ->prompt($validated['prompt']);

    return (string) $response;
  }

  public function projectGenerator(Request $request)
  {
    $response = Project::make()
      ->prompt(
        'Sistem Daur Ulang Sampah Berbasis Web'
        // model: $this->model,
      );

    return (string) $response;
  }

  public function productInfo(Request $request)
  {
    $request['prompt'] = "Beri saya list produk beserta kategorinya.";
    $response = SalesAssistant::make(auth()->user())
      ->prompt(
        $request['prompt'],
      );

    return (string) $response;
  }
}
