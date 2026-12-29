@php
    use App\Support\PageTemplate\GeneralSecondarySections;

    /** @var array{
     *     section_title: string,
     *     summary_html: string,
     *     section_background: string,
     *     items: array<int, array{
     *         title: string,
     *         summary: string,
     *         icon: ?string,
     *         link_title: string,
     *         url: string,
     *         target: string
     *     }>
     * } $block */
    $block = $block ?? [];
    $layout = $layout ?? 'default';
    $wrapModule = (bool) ($wrapModule ?? false);
    $isGeneralSecondary = $layout === 'general_secondary';
    $sectionTitle = trim((string) ($block['section_title'] ?? ''));
    $summaryHtml = (string) ($block['summary_html'] ?? '');
    $hasSummary = filled(strip_tags($summaryHtml));
    $items = $block['items'] ?? [];
    $sectionBackground = GeneralSecondarySections::normalizeNewsListBackground(
        (string) ($block['section_background'] ?? GeneralSecondarySections::NEWS_LIST_BG_GRAY),
    );
    $hasGrayBackground = $sectionBackground === GeneralSecondarySections::NEWS_LIST_BG_GRAY;
    $sectionBgColor = $hasGrayBackground
        ? GeneralSecondarySections::NEWS_LIST_BG_GRAY_COLOR
        : 'transparent';
    $isFullBleedGray = $hasGrayBackground && ! $isGeneralSecondary;
@endphp

@if(filled($sectionTitle) || $hasSummary || $items !== [])
    <section
        data-type="cardListCurated"
        @class([
            'cms-body-block cms-body-block--news-list cms-news-list-curated',
            'cms-governance-module cms-general-secondary-module' => $isGeneralSecondary || $wrapModule,
            'cms-news-list-curated--general-secondary' => $isGeneralSecondary,
            'cms-news-list-curated--full-bleed bg-[color:var(--bg-color)]' => $isFullBleedGray,
        ])
        style="
            --ipa-color-light: oklch(0.464 0 0);
            --ipa-color-dark: oklch(1 0 0);
            --light-or-dark: light;
            @if($isFullBleedGray)
            --bg-color: {{ $sectionBgColor }};
            @endif
            color: var(--ipa-color-light);
        "
    >
        <div class="inner container px-4 md:px-10 mx-auto">
            @if($isFullBleedGray)
                <div class="cms-news-list-curated__inner py-16">
            @else
            <div
                @class([
                    'cms-news-list-curated__panel rounded-lg',
                    'cms-news-list-curated__panel--gray bg-[color:var(--bg-color)]' => $hasGrayBackground,
                    'cms-news-list-curated--transparent-bg' => ! $hasGrayBackground,
                ])
                style="--bg-color: {{ $sectionBgColor }};"
            >
                <div class="cms-news-list-curated__inner px-4 md:px-10 py-16">
            @endif
                @if(filled($sectionTitle))
                    <div class="cms-news-list-curated__heading w-full text-left">
                        <h3 class="cms-section-title leading-tight tracking-[-.0253334em] mb-0 text-secondary">
                            {{ $sectionTitle }}
                        </h3>
                    </div>
                @endif

                @if($items !== [])
                    <div @class([
                        'cms-news-list-curated__grid items-start gap-x-10 gap-y-12',
                        'pt-10' => filled($sectionTitle),
                    ])>
                        @foreach ($items as $item)
                            @if($isGeneralSecondary)
                                @include('frontend.pages.partials.shared.news-list-icon-item', [
                                    'item' => $item,
                                ])
                            @else
                                @php
                                    $url = trim((string) ($item['url'] ?? ''));
                                    $title = trim((string) ($item['title'] ?? ''));
                                    $summary = trim((string) ($item['summary'] ?? ''));
                                    $target = (string) ($item['target'] ?? '');
                                    $isLink = filled($url);
                                @endphp

                                @if($isLink)
                                    <a
                                        href="{{ $url }}"
                                        @if(filled($target)) target="{{ $target }}" @endif
                                        @if($target === '_blank') rel="noopener noreferrer" @endif
                                        class="cms-news-list-curated__item cms-card-list-curated__item relative w-full rounded-lg p-8 flex flex-col self-stretch transition-all duration-300 items-start overflow-hidden border border-[#C6C6C6] group/noImageCard elevation-0 hover:elevation-3 hover:bg-grey-subtle"
                                        style="--bg-color: #F2F2F2; background-color: var(--bg-color);"
                                    >
                                        @include('frontend.pages.partials.shared.news-list-item-inner', [
                                            'tagline' => trim((string) ($item['tagline'] ?? '')),
                                            'title' => $title,
                                            'summary' => $summary,
                                            'showArrow' => true,
                                        ])
                                    </a>
                                @else
                                    <div
                                        class="cms-news-list-curated__item cms-card-list-curated__item relative w-full rounded-lg p-8 flex flex-col self-stretch transition-all duration-300 items-start overflow-hidden border border-[#C6C6C6]"
                                        style="--bg-color: #F2F2F2; background-color: var(--bg-color);"
                                    >
                                        @include('frontend.pages.partials.shared.news-list-item-inner', [
                                            'tagline' => trim((string) ($item['tagline'] ?? '')),
                                            'title' => $title,
                                            'summary' => $summary,
                                            'showArrow' => false,
                                        ])
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    </div>
                @endif

                @if($hasSummary)
                    <div
                        class="cms-news-list-curated__intro cms-page-content cms-rich-text__body text-[color:var(--ipa-color-light)] text-xl font-din mt-12"
                        data-rte="true"
                    >
                        {!! $summaryHtml !!}
                    </div>
                @endif

                </div>
            @if(! $isFullBleedGray)
            </div>
            @endif
        </div>
    </section>
@endif
