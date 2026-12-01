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

        return back()->with('success', 'Thanks! Craftlane will follow up within one business day.');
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
            'trade-admissions' => [
                'title' => 'Trade Admissions',
                'summary' => 'Skills assessment with union briefing and PPE fit.',
                'body' => 'Craftlane admissions desks log trade aptitude, union referrals, and tool crib sizes on one ERP record.',
                'image' => 'https://images.unsplash.com/photo-1560250097-0b9352846a93?auto=format&fit=crop&w=1600&q=80',
            ],
            'skilled-diplomas' => [
                'title' => 'Skilled Trades Diplomas',
                'summary' => 'Electrical, plumbing, and welding tracks with hour rubrics.',
                'body' => 'Diploma pages store competency checkpoints journeymen and registrars audit.',
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80',
            ],
            'apprenticeship-partners' => [
                'title' => 'Apprenticeship Partnerships',
                'summary' => 'Union matching, mentor logs, and OJT hours.',
                'body' => 'Apprenticeship jobs track mentor sign-offs and hour caps unions expect.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'licensure-prep' => [
                'title' => 'Licensure Exam Prep',
                'summary' => 'Code review, mock exams, and coach sessions.',
                'body' => 'Licensure prep cases attach to the same profile tool crib and registrars reference.',
                'image' => 'https://images.unsplash.com/photo-1521737711868-8c533ee5b48f?auto=format&fit=crop&w=1600&q=80',
            ],
            'tool-crib-registrar' => [
                'title' => 'Tool Crib & Registrar',
                'summary' => 'Tool checkout, transcripts, and shop fee holds.',
                'body' => 'Tool crib desks gate checkout until fees and safety modules reconcile on one status page.',
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80',
            ],
            'workforce-retraining' => [
                'title' => 'Workforce Retraining',
                'summary' => 'Rapid reskill cohorts for displaced workers.',
                'body' => 'Retraining enrollments stack toward diplomas when learners enter trade admissions.',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
