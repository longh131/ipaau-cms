@php
    /** @var array{title: string, content_html: string, button_text: string}|null $newsletter */
    $newsletter = $newsletter ?? ['title' => '', 'content_html' => '', 'button_text' => '提交'];
    $hasContent = filled($newsletter['title'] ?? null) || filled($newsletter['content_html'] ?? null);
@endphp
@if($hasContent)
        <section
          id="newsletter-section"
          data-type="newsletter"
          data-index="13"
          class="py-12 overflow-hidden bg-[color:var(--bg-color)]"
          style="
            background-image: url('{{ asset('assets/img/graphics_base.png') }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            --bg-color: transparent;
            --ipa-color-light: oklch(0.464 0 0);
            --ipa-color-dark: oklch(1 0 0);
            --light-or-dark: light;
            color: var(--ipa-color-light);
          "
        >
          <style>
            #newsletter-section .cms-newsletter-content {
              width: 100%;
              max-width: none;
              margin-left: auto;
              margin-right: auto;
              text-align: center;
            }
            #newsletter-section .cms-newsletter-content img {
              display: block;
              margin-left: auto;
              margin-right: auto;
              max-width: 100%;
              height: auto;
            }
            #newsletter-section .cms-newsletter-content p,
            #newsletter-section .cms-newsletter-content div {
              text-align: center;
            }
          </style>
          <div
            class="inner container px-4 md:px-10 mx-auto flex flex-col gap-12"
          >
            <div class="container mx-auto px-4 py-16 lg:py-20">
              <div class="content-section cms-newsletter-content">
                @if(filled($newsletter['title'] ?? null))
                <div
                  data-type="section-title"
                  data-rte="true"
                  class="font-apex-book"
                  style="
                    --ipa-color-light: oklch(0.3152 0.1176 262.41);
                    --ipa-color-dark: oklch(0.9011 0.0552 218.07);
                    color: var(--ipa-color-light);
                  "
                >
                  <div>
                    <h3 class="cms-section-title">
                      {{ $newsletter['title'] }}
                    </h3>
                  </div>
                </div>
                @endif
                @if(filled($newsletter['content_html'] ?? null))
                <div
                  class="text-[color:var(--ipa-color)] mt-8 text-xl font-din cms-page-content"
                  data-type="section-description"
                  data-rte="true"
                  style="
                    --ipa-color-light: oklch(0.464 0 0);
                    --ipa-color-dark: oklch(0.9612 0 0);
                    color: var(--ipa-color-light);
                  "
                >
                  <div>{!! $newsletter['content_html'] !!}</div>
                </div>
                @endif
              </div>
            </div>
          </div>
        </section>
@endif
