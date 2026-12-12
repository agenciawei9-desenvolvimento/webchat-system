<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function index(Request $request)
    {
        $workspaces = Workspace::orderBy('name')->get();
        $generated = session('generated_link');
        return view('admin.links.index', compact('workspaces', 'generated'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'workspace_id' => 'required|exists:workspaces,id',
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
        ]);
        $workspace = Workspace::findOrFail($data['workspace_id']);
        $phone = preg_replace('/\D+/', '', $data['phone']);
        $payload = [
            'nome' => $data['name'],
            'telefone' => $phone,
            'token' => bin2hex(random_bytes(16)),
            'emitidoEm' => time(),
        ];
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $auth = rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        $base = rtrim(config('app.url'), '/');
        $link = $base . '/' . $workspace->slug . '/?auto_inicio=1&auth=' . $auth;

        $whatsappText = "Olá {$data['name']}! Segue o link para iniciar seu atendimento: {$link}";
        $waLink = 'https://wa.me/55' . $phone . '?text=' . rawurlencode($whatsappText);

        return redirect()->route('admin.links.index')->with('generated_link', [
            'link' => $link,
            'payload' => $payload,
            'whatsapp' => $waLink,
            'workspace' => $workspace->name,
        ])->withInput();
    }
}
