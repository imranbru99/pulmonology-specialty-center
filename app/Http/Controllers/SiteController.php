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

        return back()->with('success', 'Thanks! Breathara will follow up within one business day.');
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
            'pulmonology-consult' => [
                'title' => 'Pulmonology Consult',
                'summary' => 'Specialty consult with history boards.',
                'body' => 'Breathara attaches prior imaging on the consult job.',
                'image' => 'https://images.unsplash.com/photo-1535294435445-d7249524ef2e?auto=format&fit=crop&w=1600&q=80',
            ],
            'pft-board' => [
                'title' => 'PFT Board',
                'summary' => 'Pulmonary function with result clocks.',
                'body' => 'PFT jobs publish spirometry results.',
                'image' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80',
            ],
            'asthma-copd-pathway' => [
                'title' => 'Asthma-COPD Pathway',
                'summary' => 'Inhaler plans with education clocks.',
                'body' => 'Pathway jobs attach action plans.',
                'image' => 'https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=1600&q=80',
            ],
            'bronchoscopy' => [
                'title' => 'Bronchoscopy',
                'summary' => 'Scope pathways with kit checks.',
                'body' => 'Bronch jobs verify kit lots before start.',
                'image' => 'https://images.unsplash.com/photo-1537519642618-2695fc790e07?auto=format&fit=crop&w=1600&q=80',
            ],
            'oxygen-evaluation' => [
                'title' => 'Oxygen Evaluation',
                'summary' => 'O2 evals with saturation clocks.',
                'body' => 'Oxygen slots publish titration windows.',
                'image' => 'https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?auto=format&fit=crop&w=1600&q=80',
            ],
            'sleep-referral' => [
                'title' => 'Sleep Referral',
                'summary' => 'Sleep referrals with study clocks.',
                'body' => 'Referral jobs attach study checklists.',
                'image' => 'https://images.unsplash.com/photo-1540946485063-a40bc277dc44?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
