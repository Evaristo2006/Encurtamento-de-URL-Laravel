<?php

namespace App\Http\Controllers;

use App\Models\Short_Url;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    // Mostrar todos os links encurtados
    public function index()
    {

        $urls = Short_Url::paginate(3)->withQueryString();
        return view('short.index', compact('urls'));
    }

    // Salvar novo link
    public function store(Request $request)
    {
        $request->validate([
            'original_Url' => 'required|url'
        ]);

        // Gerar código curto único
        $shortCode = Str::random(6);
        while (Short_Url::where('short_code', $shortCode)->exists()) {
            $shortCode = Str::random(6);
        }

        Short_Url::create([
            'original_Url' => $request->original_Url,
            'short_code' => $shortCode
        ]);

        return redirect()->back()->with('success', 'URL encurtada com sucesso!');
    }

    // Redirecionar quando clicam no link curto
    public function redirect($shortCode)
    {
        $shortUrl = Short_Url::where('short_code', $shortCode)->firstOrFail();

        // Aqui você pode implementar contagem de cliques se quiser

        return redirect($shortUrl->original_Url);
    }
    public function destroy(Short_Url $short_url, $id)
    {
        $shortCode = Short_Url::findOrFail($id)->delete();
        return redirect()-> route('short.index')->with('success', 'Url excluída');
    }
}
