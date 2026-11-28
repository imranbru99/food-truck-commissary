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

        return back()->with('success', 'Thanks! Bayprep will follow up within one business day.');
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
            'prep-station-hours' => [
                'title' => 'Prep Station Hours',
                'summary' => 'Hourly shared kitchen stations with cleanup standards.',
                'body' => 'Bayprep books stations with badge windows and sanitation checklists.',
                'image' => 'https://images.unsplash.com/photo-1565123409695-7b5ef63a2efb?auto=format&fit=crop&w=1600&q=80',
            ],
            'cold-storage-locker' => [
                'title' => 'Cold Storage Locker',
                'summary' => 'Labeled cold lockers for fleet inventory.',
                'body' => 'Cold lockers track tenant assignments so crates stay attributable.',
                'image' => 'https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1600&q=80',
            ],
            'dry-locker' => [
                'title' => 'Dry Locker',
                'summary' => 'Dry goods lockers for packaging and paper goods.',
                'body' => 'Dry lockers sync with lease records in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80',
            ],
            'truck-bay-lease' => [
                'title' => 'Truck Bay Lease',
                'summary' => 'Overnight and monthly truck bay access.',
                'body' => 'Bay leases include badge access and parking notes for East Bay fleets.',
                'image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80',
            ],
            'permit-packet-support' => [
                'title' => 'Permit Packet Support',
                'summary' => 'Document packets for local commissary letters.',
                'body' => 'Permit support packages help operators gather commissary documentation.',
                'image' => 'https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1600&q=80',
            ],
            'event-staging-slot' => [
                'title' => 'Event Staging Slot',
                'summary' => 'Pre-event staging for multi-truck pops.',
                'body' => 'Staging slots schedule load-out windows before festival service.',
                'image' => 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
