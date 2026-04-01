<x-layouts.marketing title="FAQ">
    <section class="mx-auto max-w-5xl px-6 py-20 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-600">FAQ</p>
        <h1 class="mt-4 text-5xl font-black tracking-tight text-slate-900">Frequently asked questions</h1>
        <p class="mt-6 text-lg leading-8 text-slate-600">Answers to common questions about delivery times, file formats, revisions, and digitizing workflow.</p>

        <div class="mt-12 space-y-6">
            @foreach ($faqs as $faq)
                <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/60">
                    <h2 class="text-2xl font-semibold text-slate-900">{{ $faq['question'] }}</h2>
                    <p class="mt-4 text-sm leading-8 text-slate-600">{{ $faq['answer'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.marketing>
