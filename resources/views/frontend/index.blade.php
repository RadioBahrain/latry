@extends('frontend.layouts.app')

@section('title', 'The Four Elements')

@push('after-styles')
<style>html { scroll-behavior: smooth; }</style>
@endpush

@section('content')

    {{-- Hero --}}
    <section aria-label="Introduction" class="flex items-center justify-center min-h-screen bg-gradient-to-b from-gray-900 to-gray-800 text-white -mx-5 px-6">
        <div class="text-center max-w-3xl">
            <p class="text-5xl mb-6" aria-hidden="true">🌍💧🔥💨</p>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">The Four Elements of Life</h1>
            <p class="text-lg md:text-xl text-gray-300 mb-10">Earth. Water. Fire. Air. Four fundamental forces that shape existence, inspire balance, and sustain all living things.</p>
            <a href="#earth" class="inline-block bg-white text-gray-900 font-semibold px-8 py-3 rounded-full shadow-lg hover:bg-gray-100 transition">Explore the Elements</a>
        </div>
    </section>

    {{-- Earth --}}
    <section id="earth" aria-label="Earth" class="flex items-center min-h-screen bg-gradient-to-br from-green-900 via-green-700 to-yellow-800 text-white -mx-5 px-6">
        <div class="container py-24">
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-8xl mb-6" aria-hidden="true">🌍</p>
                    <h2 class="text-5xl font-bold mb-4">Earth</h2>
                    <p class="text-xl text-green-200 mb-2 font-semibold uppercase tracking-widest">Foundation &bull; Stability &bull; Growth</p>
                    <p class="text-lg text-green-100 mt-6 leading-relaxed">
                        Earth is the bedrock of existence — solid, nurturing, and enduring. It provides the fertile ground from which all life springs forth. Like the mountains that stand unmoved and the soil that yields nourishment, Earth embodies patience and resilience. It grounds us, reminding us to stay rooted even as we grow toward the sky.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌱</p>
                        <h3 class="font-bold text-lg">Growth</h3>
                        <p class="text-green-200 text-sm mt-1">Every seed holds the promise of a forest.</p>
                    </div>
                    <div class="bg-green-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">⛰️</p>
                        <h3 class="font-bold text-lg">Strength</h3>
                        <p class="text-green-200 text-sm mt-1">Unmovable, ancient, and steadfast.</p>
                    </div>
                    <div class="bg-green-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🪨</p>
                        <h3 class="font-bold text-lg">Stability</h3>
                        <p class="text-green-200 text-sm mt-1">A firm foundation for all living things.</p>
                    </div>
                    <div class="bg-green-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌾</p>
                        <h3 class="font-bold text-lg">Nourishment</h3>
                        <p class="text-green-200 text-sm mt-1">Sustaining life through abundance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Water --}}
    <section id="water" aria-label="Water" class="flex items-center min-h-screen bg-gradient-to-br from-blue-900 via-blue-600 to-cyan-500 text-white -mx-5 px-6">
        <div class="container py-24">
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                <div class="order-2 md:order-1 grid grid-cols-2 gap-4">
                    <div class="bg-blue-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌊</p>
                        <h3 class="font-bold text-lg">Flow</h3>
                        <p class="text-blue-200 text-sm mt-1">Always finding a way forward.</p>
                    </div>
                    <div class="bg-blue-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">💧</p>
                        <h3 class="font-bold text-lg">Life</h3>
                        <p class="text-blue-200 text-sm mt-1">The source of all living things.</p>
                    </div>
                    <div class="bg-blue-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🧊</p>
                        <h3 class="font-bold text-lg">Adaptability</h3>
                        <p class="text-blue-200 text-sm mt-1">Shifting form to meet any challenge.</p>
                    </div>
                    <div class="bg-blue-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌧️</p>
                        <h3 class="font-bold text-lg">Renewal</h3>
                        <p class="text-blue-200 text-sm mt-1">Cleansing and refreshing the world.</p>
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    <p class="text-8xl mb-6" aria-hidden="true">💧</p>
                    <h2 class="text-5xl font-bold mb-4">Water</h2>
                    <p class="text-xl text-blue-200 mb-2 font-semibold uppercase tracking-widest">Flow &bull; Life &bull; Adaptability</p>
                    <p class="text-lg text-blue-100 mt-6 leading-relaxed">
                        Water is the essence of life — fluid, adaptable, and life-giving. It flows around obstacles, nourishing everything it touches. Oceans, rivers, and rain connect every corner of our world. Water teaches us the wisdom of adaptability: to take the shape of any vessel, to wear down stone not through force but persistence, and to sustain all living things on its endless journey.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Fire --}}
    <section id="fire" aria-label="Fire" class="flex items-center min-h-screen bg-gradient-to-br from-red-900 via-orange-600 to-yellow-500 text-white -mx-5 px-6">
        <div class="container py-24">
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="text-8xl mb-6" aria-hidden="true">🔥</p>
                    <h2 class="text-5xl font-bold mb-4">Fire</h2>
                    <p class="text-xl text-orange-200 mb-2 font-semibold uppercase tracking-widest">Energy &bull; Passion &bull; Transformation</p>
                    <p class="text-lg text-orange-100 mt-6 leading-relaxed">
                        Fire is the spark of creation — powerful, radiant, and transformative. It warms us, illuminates the darkness, and drives us forward with its relentless energy. Fire represents our inner drive: the passion that fuels our dreams and the courage to forge new paths. From the first campfire to the stars above, fire has guided humanity through every age.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-red-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">✨</p>
                        <h3 class="font-bold text-lg">Energy</h3>
                        <p class="text-orange-200 text-sm mt-1">Igniting the spark within.</p>
                    </div>
                    <div class="bg-red-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">❤️‍🔥</p>
                        <h3 class="font-bold text-lg">Passion</h3>
                        <p class="text-orange-200 text-sm mt-1">The heat that drives our purpose.</p>
                    </div>
                    <div class="bg-red-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌋</p>
                        <h3 class="font-bold text-lg">Power</h3>
                        <p class="text-orange-200 text-sm mt-1">Raw force reshaping the world.</p>
                    </div>
                    <div class="bg-red-800 bg-opacity-60 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">💡</p>
                        <h3 class="font-bold text-lg">Illumination</h3>
                        <p class="text-orange-200 text-sm mt-1">Lighting the way through darkness.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Air --}}
    <section id="air" aria-label="Air" class="flex items-center min-h-screen bg-gradient-to-br from-sky-300 via-indigo-200 to-white text-gray-800 -mx-5 px-6">
        <div class="container py-24">
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                <div class="grid grid-cols-2 gap-4 order-2 md:order-1">
                    <div class="bg-sky-200 bg-opacity-70 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌬️</p>
                        <h3 class="font-bold text-lg">Freedom</h3>
                        <p class="text-sky-700 text-sm mt-1">Boundless and unrestrained.</p>
                    </div>
                    <div class="bg-sky-200 bg-opacity-70 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🕊️</p>
                        <h3 class="font-bold text-lg">Peace</h3>
                        <p class="text-sky-700 text-sm mt-1">A gentle breeze that soothes the soul.</p>
                    </div>
                    <div class="bg-sky-200 bg-opacity-70 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🌪️</p>
                        <h3 class="font-bold text-lg">Change</h3>
                        <p class="text-sky-700 text-sm mt-1">Invisible force, undeniable impact.</p>
                    </div>
                    <div class="bg-sky-200 bg-opacity-70 rounded-2xl p-6 text-center shadow-lg">
                        <p class="text-4xl mb-2" aria-hidden="true">🫁</p>
                        <h3 class="font-bold text-lg">Breath</h3>
                        <p class="text-sky-700 text-sm mt-1">The first gift and last farewell of life.</p>
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    <p class="text-8xl mb-6" aria-hidden="true">💨</p>
                    <h2 class="text-5xl font-bold mb-4 text-gray-900">Air</h2>
                    <p class="text-xl text-sky-700 mb-2 font-semibold uppercase tracking-widest">Freedom &bull; Movement &bull; Breath</p>
                    <p class="text-lg text-gray-700 mt-6 leading-relaxed">
                        Air is the invisible thread that connects all living things — the breath of life that fills our lungs and carries seeds across the world. Though unseen, its presence is felt in every whisper of the wind and every breath we draw. Air represents freedom, movement, and infinite possibility. It surrounds and sustains us, reminding us that the most vital things in life are often those we cannot see.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer CTA --}}
    <section aria-label="Closing" class="flex items-center justify-center py-20 bg-gray-900 text-white -mx-5 px-6">
        <div class="text-center max-w-2xl">
            <p class="text-4xl mb-4" aria-hidden="true">🌍💧🔥💨</p>
            <h2 class="text-3xl md:text-4xl font-bold mb-4">In Balance, All Things Flourish</h2>
            <p class="text-gray-400 text-lg">The four elements have inspired philosophers, artists, and thinkers for millennia. Together they represent the harmony that sustains life on Earth.</p>
        </div>
    </section>

@endsection
