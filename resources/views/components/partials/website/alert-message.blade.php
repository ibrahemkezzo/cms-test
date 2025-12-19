@if (session('message'))
    @php
        $type = session('message.type') ?? 'success';
        $content = session('message.content') ?? '';
        $img = session('message.img') ?? null;

        $icons = [
            'success' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
            'error'   => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
            'warning' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>',
        ];

        $colors = [
            'success' => 'bg-emerald-500/90 border-emerald-400 text-white',
            'error'   => 'bg-red-500/90 border-red-400 text-white',
            'warning' => 'bg-amber-500/90 border-amber-400 text-white',
        ];

        $icon = $icons[$type] ?? $icons['success'];
        $colorClass = $colors[$type] ?? $colors['success'];
    @endphp

    @if ($content && !$img)
        <div id="text-toast"
             class="fixed bottom-10 left-1/2 -translate-x-1/2 translate-y-20 opacity-0 z-[9998] min-w-[320px] max-w-[90vw]
                    flex items-center p-4 rounded-2xl border backdrop-blur-xl shadow-2xl transition-all duration-700 ease-out {{ $colorClass }}">
            <div class="flex-shrink-0 mr-3">
                {!! $icon !!}
            </div>
            <div class="font-bold text-sm md:text-base">
                {{ $content }}
            </div>
            <button onclick="closeToast('text-toast')" class="ml-auto bg-white/20 hover:bg-white/30 rounded-full p-1 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    @endif

    @if ($img)
        <div id="image-overlay" class="fixed inset-0 z-[9997] bg-[#87365b]/30 backdrop-blur-md opacity-0 transition-opacity duration-700 pointer-events-none"></div>

        <div id="image-toast"
             class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 scale-[0.5] opacity-0 z-[9999] transition-all duration-1000 cubic-bezier(0.18, 0.89, 0.32, 1.38) pointer-events-none">

            <div class="relative p-3 md:p-5 bg-white/20 rounded-[40px] backdrop-blur-3xl border border-white/40 shadow-[0_30px_60px_rgba(0,0,0,0.4)]">
                <img src="{{ $img }}" alt="Achievement"
                     class="w-[280px] h-[380px] md:w-[380px] md:h-[510px] object-contain rounded-[30px] border-[6px] border-white shadow-xl">

                @if ($content)
                    <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 bg-gradient-to-r from-[#87365b] to-[#a45c7d] text-white px-8 py-3 rounded-full text-lg font-bold shadow-2xl border-2 border-white/30 whitespace-nowrap">
                        {{ $content }}
                    </div>
                @endif
            </div>
        </div>
    @endif

   
    <script>
        function closeToast(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('opacity-0', 'translate-y-20');
                setTimeout(() => el.remove(), 700);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Logic for Text Toast
            const textToast = document.getElementById('text-toast');
            if (textToast) {
                setTimeout(() => {
                    textToast.classList.remove('opacity-0', 'translate-y-20');
                    textToast.classList.add('translate-y-0');
                }, 100);

                setTimeout(() => closeToast('text-toast'), 4000);
            }

            // Logic for Image Toast
            const imageToast = document.getElementById('image-toast');
            const overlay = document.getElementById('image-overlay');
            if (imageToast) {
                overlay.classList.remove('opacity-0');
                overlay.classList.add('opacity-100');

                setTimeout(() => {
                    imageToast.classList.remove('opacity-0', 'scale-[0.5]');
                    imageToast.classList.add('opacity-100', 'scale-100');
                }, 150);

                setTimeout(() => {
                    imageToast.classList.add('opacity-0', 'scale-[0.8]');
                    overlay.classList.add('opacity-0');
                    setTimeout(() => {
                        imageToast.remove();
                        overlay.remove();
                    }, 1000);
                }, 4000);
            }
        });
    </script>


    @php session()->forget('message'); @endphp
@endif
