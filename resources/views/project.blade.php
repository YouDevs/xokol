<x-layouts.public :title="'XOKOL | Proyecto'">

    @push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.core.min.css">

    <style>
        .project-title-block {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .project-title-block p,
        .project-title-block h1,
        .project-title-block h2,
        .project-title-block h3 {
            margin: 0;
            color: #fff;
            font-weight: 700;
            line-height: 0.95;
            letter-spacing: -0.04em;
            text-transform: uppercase;
        }
        .project-title-block .ql-size-small {
            font-size: 0.85rem;
            letter-spacing: 0.35em;
            line-height: 1.2;
            display: inline-block;
        }
        .project-title-block .ql-size-large {
            font-size: clamp(2rem, 4vw, 3.5rem);
        }
        .project-title-block .ql-size-huge {
            font-size: clamp(2.6rem, 5vw, 4.75rem);
        }
        .project-title-block h1 {
            font-size: clamp(2.6rem, 5vw, 4.75rem);
        }
        .project-title-block h2 {
            font-size: clamp(2.2rem, 4.5vw, 3rem);
        }
        .project-title-block h3 {
            font-size: clamp(1.75rem, 3.6vw, 3rem);
        }

        /* Estilos bloques de contenido */
        .project-content-block {
            color: rgb(203 213 225);
            font-size: clamp(1.125rem, 2vw, 1.5rem);
            font-weight: 300;
            line-height: 1.7;
        }

        .project-content-block > * + * {
            margin-top: 1rem;
        }

        .project-content-block p {
            margin: 0;
        }

        .project-content-block ul,
        .project-content-block ol {
            padding-left: 1.5rem;
        }

        .project-content-block ul {
            list-style: disc;
        }

        .project-content-block ol {
            list-style: decimal;
        }

        .project-content-block a {
            color: #74ec18;
            text-decoration: underline;
        }

        .project-content-block blockquote {
            border-left: 3px solid rgba(116, 236, 24, 0.45);
            padding-left: 1rem;
            color: #fff;
        }

        .related-project-services {
            color: rgb(148 163 184);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.25em;
            text-transform: uppercase
        }

    </style>
    @endpush

    <section class="relative h-screen w-full flex flex-col justify-end overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img alt="Project Hero" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-1000"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTVO4cJ9DON_clO_Kg_J5zMC03VuUIpJf0fE1_jipfnNyWb-KXENx6NF1zCJHhtUSnZEGSOEZO6aeQMvMZi4NIteUjTTegeUz7bPNleoB7EgzgjV9jpqa8bIwTphcUttnY8vvKdBZIowrX7wBQq0IS2feVg9FiRoe69GpanH55Qk-jm4cqI6fXtZwa9dZQ-s9w_6dpxauyfhdFinc2mDdRqvU7jFhGmaCc1srHskIdqpXSj48VIffrAm858LT5IjV5yfSxkcpmHZc3" />
            <div class="absolute inset-0 bg-gradient-to-t from-background-dark via-background-dark/40 to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 pb-20 w-full">
            <div class="flex flex-wrap gap-3 mb-8">
                @foreach ($project->services as $service)
                    <span
                        class="px-4 py-1.5 rounded-full border border-primary/50 text-primary text-xs font-bold uppercase tracking-widest bg-primary/10"
                    >
                    {{ $service->name }}
                    </span>
                @endforeach
            </div>
            <h1
                class="text-6xl md:text-8xl lg:text-[10rem] font-bold leading-[0.85] tracking-tighter uppercase mb-6"
            >
                {{ $titleMain }}
                <br>
                <span class="text-primary italic">{{ $titleAccent }}</span>
            </h1>
            <p class="max-w-xl text-lg text-slate-300 font-light leading-relaxed">
                {{ $project->description }}
            </p>
        </div>
        <div class="absolute bottom-0 right-0 z-20 bg-primary px-8 py-6 hidden lg:flex items-center gap-12 rounded-tl-3xl">
            <div class="flex flex-col">
                <span class="text-[10px] uppercase font-bold text-black/60 tracking-widest">Vistas</span>
                <span class="text-2xl font-bold text-black tracking-tighter">{{ number_format($project->views_count) }}</span>
            </div>
            <div class="flex flex-col">
                <span class="text-[10px] uppercase font-bold text-black/60 tracking-widest">Likes</span>
                <span class="text-2xl font-bold text-black tracking-tighter">{{ number_format($project->likes_count) }}</span>
            </div>
            <form action="{{ route('project.register-like', $project) }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="group flex items-center gap-3 px-6 py-3 rounded-xl {{ $alreadyLiked ? 'bg-neutral-900 text-primary cursor-not-allowed': 'bg-black hover:bg-neutral-900 transition-all text-white' }}"
                    @disabled($alreadyLiked)
                    >
                    <span class="material-symbols-outlined text-primary">favorite</span>
                    <span class="text-sm font-bold uppercase tracking-widest">Me gusta</span>
                </button>
            </form>
        </div>
    </section>

    <section class="py-24 md:py-40 bg-background-dark">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-12 items-start">
        @foreach ($project->contentBlocks as $block)
            @switch($block->type)
                @case('title')
                    <div class="md:col-span-4">
                        {{-- <h3 class="text-xs font-bold text-primary uppercase tracking-[0.3em] mb-4">01. El Desaf&iacute;o</h3>
                        <h2 class="text-4xl font-bold tracking-tight uppercase leading-none">Redefinir lo<br>subterr&aacute;neo.</h2> --}}
                        <div class="project-title-block">
                            {!! $block->title !!}
                        </div>

                    </div>
                    @break
                @case('content')
                    <div class="md:col-span-8">
                        <div class="project-content-block">
                            {!! $block->content !!}
                        </div>
                    </div>
                    @break
                @case('image_path')
                    <div class="col-span-1 md:col-span-12 w-screen relative left-1/2 -translate-x-1/2 px-4 md:px-10 py-10">
                        <div class="w-full rounded-2xl overflow-hidden">
                            <img
                                alt="{{ $block->type }}"
                                class="w-full h-full"
                                src="{{ Storage::url($block->image_path) }}"
                            />
                        </div>
                    </div>
                    @break
            @endswitch
        @endforeach
            </div>
        </section>

    <section class="py-24 border-t border-white/5 bg-background-dark/50">
        <div class="max-w-7xl mx-auto px-6">

            @if($relatedProjects->count())
                <div class="flex items-end justify-between mb-16">
                    <div>
                        <h3 class="text-xs font-bold text-primary uppercase tracking-[0.3em] mb-4">Sigue explorando</h3>
                        <h2 class="text-5xl font-bold tracking-tighter uppercase">M&aacute;s proyectos</h2>
                    </div>
                    <a class="group flex items-center gap-4 text-sm font-bold uppercase tracking-widest hover:text-primary transition-colors"
                        href="{{ route('index') }}#proyectos">Ver todos <span
                            class="material-symbols-outlined group-hover:translate-x-2 transition-transform">arrow_forward</span></a>
                </div>
                <div class="glide related-projects-glide">
                    <div class="glide__track" data-glide-el="track">
                        <ul class="glide__slides">
                            @foreach ($relatedProjects as $related)
                            <li class="glide__slide">
                                <article class="group cursor-pointer h-full">
                                    <a class="related-project-card" href="{{ route('project', $related) }}">
                                        <div class="aspect-[16/10] rounded-2xl overflow-hidden mb-6 bg-card-dark border border-white/10">
                                            <img alt="{{ $related->title }}"
                                                class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700"
                                                src="{{ Storage::url($related->image_carousel) }}" />
                                        </div>
                                        <div class="flex justify-between items-start gap-4">
                                            <div>
                                                <h4 class="text-2xl font-bold uppercase tracking-tight mb-2">{{ $related->title }}</h4>
                                                <p class="related-project-services">
                                                    {{ $related->services->pluck('name')->join(' / ') }}
                                                </p>
                                            </div>
                                            <span class="material-symbols-outlined text-primary opacity-0 group-hover:opacity-100 transition-opacity">north_east</span>
                                        </div>
                                    </a>
                                </article>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="py-24 px-6 md:px-12 bg-background-dark border-t border-white/5" id="contacto">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <div>
                <h2 class="text-5xl md:text-7xl font-bold mb-8 tracking-tighter">Hagamos algo <br><span
                        class="text-primary italic">incre&iacute;ble</span></h2>
                <p class="text-slate-400 text-lg mb-12 max-w-md">Cu&eacute;ntanos sobre tu proyecto. Estamos listos para llevar tu marca
                    al siguiente nivel.</p>
            </div>
            <x-contact-form :services="$services" />
        </div>
    </section>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/glide.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        let relatedProjectsCarousel = document.querySelector('.related-projects-glide');

        if (!relatedProjectsCarousel) {
            return;
        }

        new Glide(relatedProjectsCarousel, {
            type: 'carousel',
            perView: 2,
            gap: 32,
            bound: true,
            breakpoints: {
                1024: {
                    perView: 1.25
                },
                768: {
                    perView: 1
                }
            }
        }).mount();
    });
    </script>
    @endpush
</x-layouts.public>