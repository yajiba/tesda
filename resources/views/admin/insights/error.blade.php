<x-insights.shell title="Report unavailable">
    <section class="ins-card">
        <h1>Unable to load this view</h1>
        <p role="alert">{{ $message }}</p>
        <div class="ins-actions">
            <a class="ins-button" href="{{ request()->fullUrl() }}">Retry</a>
            <a class="ins-button" href="{{ request()->url() }}">Reset filters</a>
            <a class="ins-button" href="{{ route('admin.reports') }}">Reports Center</a>
        </div>
    </section>
</x-insights.shell>
