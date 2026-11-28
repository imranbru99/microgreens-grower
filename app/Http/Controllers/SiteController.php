<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Leafrail will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'chef-tray-standing' => [
                'title' => 'Chef Tray Standing Order',
                'summary' => 'Weekly cut trays sized for line garnish and salad programs.',
                'body' => 'Leafrail schedules seed density and harvest windows against your standing order so pea shoots and radish arrive with consistent cut weight.',
                'image' => 'https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?auto=format&fit=crop&w=1600&q=80',
            ],
            'csa-share' => [
                'title' => 'CSA Share',
                'summary' => 'Biweekly home shares with rotating microgreen mixes.',
                'body' => 'CSA members get rotating flavor notes and clear pickup or drop windows tracked in the same ERP as restaurant accounts.',
                'image' => 'https://images.unsplash.com/photo-1584473457409-ae292b4daf1c?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-mix-grow' => [
                'title' => 'Custom Mix Grow',
                'summary' => 'Chef-specified blends grown to a plated flavor target.',
                'body' => 'We trial seed ratios, log light hours, and lock a SKU once the mix holds through service.',
                'image' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1600&q=80',
            ],
            'chef-sample-box' => [
                'title' => 'Chef Sample Box',
                'summary' => 'Small tasting trays for menu development before a standing order.',
                'body' => 'Sample boxes include cut notes and suggested plate uses so purchasing can approve a mix without committing a full rack.',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1600&q=80',
            ],
            'metro-delivery' => [
                'title' => 'Metro Delivery Route',
                'summary' => 'Thursday–Saturday kitchen drops across Portland metro.',
                'body' => 'Routes batch by neighborhood so greens spend less time in a warm van and invoices match what was cut.',
                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80',
            ],
            'seed-start-batch' => [
                'title' => 'Seed Start Batch',
                'summary' => 'Bulk seed starts for partner growers and education kitchens.',
                'body' => 'Seed starts include density guidance and germination windows so partner rooms stay aligned with Leafrail lots.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
