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
    public function workspace(): View
    {
        return view('pages.workspace');
    }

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

        return back()->with('success', 'Thanks! ParcelKit will follow up within one business day.');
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
            'ai-teacher-observation-tool-workspace' => [
                'title' => 'AI Teacher Observation Tool Workspace',
                'summary' => 'Primary visual tool screen with guided steps.',
                'body' => 'ParcelKit Ai keeps AI Teacher Observation Tool work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
            ],
            'ai-teacher-observation-tool-batch' => [
                'title' => 'Batch Queue',
                'summary' => 'Stack multiple jobs and watch progress.',
                'body' => 'ParcelKit Ai keeps AI Teacher Observation Tool work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
            ],
            'ai-teacher-observation-tool-presets' => [
                'title' => 'Presets Library',
                'summary' => 'Saved defaults for repeatable outcomes.',
                'body' => 'ParcelKit Ai keeps AI Teacher Observation Tool work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1200&q=80',
            ],
            'ai-teacher-observation-tool-export' => [
                'title' => 'Export Center',
                'summary' => 'Download, share links, and retention windows.',
                'body' => 'ParcelKit Ai keeps AI Teacher Observation Tool work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'ai-teacher-observation-tool-analytics' => [
                'title' => 'Usage Analytics',
                'summary' => 'Admin overview metrics for every run.',
                'body' => 'ParcelKit Ai keeps AI Teacher Observation Tool work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=1400&q=80',
            ],
            'ai-teacher-observation-tool-support' => [
                'title' => 'Guided Support',
                'summary' => 'KB articles and AI FAQ for common blockers.',
                'body' => 'ParcelKit Ai keeps AI Teacher Observation Tool work visible from input to export.',
                'image' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1400&q=80',
            ],
        ];
    }
}
