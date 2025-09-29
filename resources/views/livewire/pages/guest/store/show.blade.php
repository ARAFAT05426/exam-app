<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-10 lg:gap-12">
            <livewire:pages.guest.store.partial.gallery :product="$product" />
            <livewire:pages.guest.store.partial.info :product="$product" />
        </div>
        <livewire:pages.guest.store.partial.details :product="$product" />
    </div>

    <style>
        .prose {
            line-height: 1.6;
        }

        .prose h1 {
            font-size: 2rem;
            font-family: "Open Sans", serif;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .prose h2 {
            font-size: 1.75rem;
            font-family: "Open Sans", serif;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .prose h3 {
            font-size: 1.5rem;
            font-family: "Open Sans", serif;
            font-weight: 600;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .prose h4 {
            font-size: 1.25rem;
            font-family: "Open Sans", serif;
            font-weight: 600;
            margin-top: 0.75rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .prose h5 {
            font-size: 1.125rem;
            font-family: "Open Sans", serif;
            font-weight: 600;
            margin-top: 0.5rem;
            margin-bottom: 0.25rem;
            line-height: 1.3;
        }

        .prose h6 {
            font-size: 1rem;
            font-family: "Open Sans", serif;
            font-weight: 600;
            margin-top: 0.5rem;
            margin-bottom: 0.25rem;
            line-height: 1.3;
        }

        .prose a {
            text-decoration: underline;
            font-weight: 500;
            transition: color 0.2s;
        }

        .prose ul,
        .prose ol {
            padding-left: 1.25rem;
            margin-top: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .prose ul {
            list-style-type: disc;
        }

        .prose ol {
            list-style-type: decimal;
        }

        .prose ul li,
        .prose ol li {
            margin-bottom: 0.25rem;
            padding-left: 0.25rem;
        }

        .prose table {
            width: 100%;
            table-layout: fixed;
            /* ensures equal column distribution */
            margin: 1rem 0;
            border-collapse: collapse;
        }

        .prose tr {
            border-bottom: 1px solid hsl(240 5.9% 90%);
        }

        .prose th {
            background-color: hsl(240 5.9% 90%);
            font-weight: 600;
        }

        .prose td,
        .prose th {
            padding: 0.75rem;
            vertical-align: top;

            /* wrapping rules */
            word-wrap: break-word;
            /* legacy */
            overflow-wrap: break-word;
            /* modern */
            white-space: normal !important;
        }

        .prose img {
            max-width: 100%;
            height: auto;
            margin: 1rem 0;
            border-radius: 0.375rem;
        }

        .prose blockquote {
            border-left: 2.5px solid hsl(240 5.9% 90%);
            padding-left: 1rem;
            font-style: italic;
            margin: 1rem 0;
        }

        @media (min-width: 640px) {
            .prose h1 {
                font-size: 2.5rem;
            }

            .prose h2 {
                font-size: 2rem;
            }

            .prose h3 {
                font-size: 1.75rem;
            }

            .prose h5 {
                font-size: 1.25rem;
            }

            .prose h6 {
                font-size: 1.125rem;
            }
        }

        @media (min-width: 768px) {
            .prose h1 {
                font-size: 3rem;
            }

            .prose h2 {
                font-size: 2.25rem;
            }

            .prose h3 {
                font-size: 2rem;
            }

            .prose h4 {
                font-size: 1.5rem;
            }

            .prose h5 {
                font-size: 1.375rem;
            }

            .prose h6 {
                font-size: 1.25rem;
            }

            .prose table {
                display: table;
            }
        }
    </style>
</section>
