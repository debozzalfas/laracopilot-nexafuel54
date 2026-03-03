@extends('layouts.app')

@section('title', 'Contact — Lumière')

@section('content')

<section class="py-20 bg-gray-50 min-h-[70vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="text-brand-500 text-sm font-semibold tracking-widest uppercase">Get In Touch</span>
            <h1 class="text-3xl sm:text-4xl font-serif font-bold text-gray-900 mt-2">We'd Love to Hear From You</h1>
            <p class="text-gray-500 mt-3">Have a question or feedback? Our team typically responds within 24 hours.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

            {{-- Contact Form --}}
            <div class="lg:col-span-3 bg-white rounded-2xl border border-gray-100 p-8">
                <form class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">First Name</label>
                            <input type="text" placeholder="Jane" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Last Name</label>
                            <input type="text" placeholder="Doe" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-400 transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" placeholder="jane@example.com" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-400 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject</label>
                        <select class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600 focus:outline-none focus:border-brand-400 transition-colors bg-white">
                            <option>Order Enquiry</option>
                            <option>Product Question</option>
                            <option>Returns & Refunds</option>
                            <option>Partnership</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Message</label>
                        <textarea rows="5" placeholder="Tell us how we can help..." class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-400 transition-colors resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gray-900 hover:bg-brand-600 text-white font-semibold py-3.5 rounded-xl transition-all duration-200 hover:shadow-md">
                        Send Message
                    </button>
                </form>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6">
                @foreach([
                    ['📍', 'Address',  '25 Design Quarter, London, W1T 4JF, United Kingdom'],
                    ['📧', 'Email',    'hello@lumiere.shop'],
                    ['📞', 'Phone',    '+44 (0) 20 7946 0958'],
                    ['⏰', 'Hours',    'Mon–Fri: 9am – 6pm GMT\nSat: 10am – 4pm GMT'],
                ] as [$icon, $label, $value])
                <div class="bg-white rounded-2xl border border-gray-100 p-6 flex items-start gap-4">
                    <span class="text-2xl flex-shrink-0">{{ $icon }}</span>
                    <div>
                        <div class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">{{ $label }}</div>
                        <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $value }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
