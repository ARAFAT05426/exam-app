@props(['number'])

@if ($number)
    <div x-data="whatsApp()" class="fixed bottom-20 md:bottom-6 right-6 z-5" x-cloak>
        <!-- Chat Dialog -->
        <section x-show="isOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-10 scale-75"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-10 scale-75" class="fixed bottom-24 right-6 w-full max-w-xs"
            role="dialog" aria-modal="true" aria-labelledby="whatsapp-chat-title"
            aria-describedby="whatsapp-chat-description">
            <div class="bg-bg-primary rounded-sm border-0.25 border-green-400 overflow-hidden">
                <!-- Header -->
                <header class="bg-gradient-to-r from-green-500 to-green-600 px-5 py-2.5">
                    <div class="flex items-center justify-between text-white">
                        <div class="flex items-center space-x-2">
                            <div class="px-2.5 py-2 bg-white/25 rounded-sm flex-center" aria-hidden="true">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z">
                                    </path>
                                </svg>
                            </div>
                            <div class="space-y-0.5">
                                <h3 id="whatsapp-chat-title" class="h8 font-bold font-montserrat">WhatsApp Chat</h3>
                                <p id="whatsapp-chat-description" class="text-xsm opacity-75">We typically reply
                                    instantly</p>
                            </div>
                        </div>
                        <button @click="close()"
                            class="px-2.5 py-1 flex-center bg-white/25 rounded-full hover:bg-white/25 transition-all"
                            aria-label="Close chat">
                            ✕
                        </button>
                    </div>
                </header>

                <!-- Message Form -->
                <form class="p-5 space-y-2.5" @submit.prevent="send()">
                    <div class="space-y-1.5">
                        <label for="whatsapp-message" class="block font-medium tracking-wide text-base lg:text-lg">
                            Send us a message
                        </label>
                        <div>
                            <textarea id="whatsapp-message" x-model="message" x-ref="messageInput" @keydown.enter.prevent="send()"
                                class="w-full px-5 py-3.5 text-sm bg-transparent border-0.25 border-[hsl(240_5.9%_90%)] rounded-sm outline-none resize-y focus:ring-0 focus:border-green-500"
                                placeholder="Hi! I'd like to chat..." rows="5" maxlength="1000" aria-describedby="char-count"></textarea>
                            <span id="char-count" class="block -mt-0.5 text-xxs italic opacity-75"
                                x-text="`${message.length}/1000`"></span>
                        </div>
                    </div>

                    <button type="submit" :disabled="!canSend"
                        :class="canSend ? 'bg-green-500 hover:bg-green-600 text-white' :
                            'bg-gray-100 text-gray-400 cursor-not-allowed'"
                        class="w-full px-3.5 py-3 flex-center gap-1.5 font-medium text-sm rounded-sm transition-all duration-200">
                        <svg class="size-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z">
                            </path>
                        </svg>
                        <span>Send Message</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- Floating Action Button -->
        <button @click="toggle()"
            class="group relative p-3 flex-center bg-green-500 hover:bg-green-600 text-white rounded-sm hover:shadow-sm transition-all duration-300"
            aria-label="Open WhatsApp chat" aria-expanded="false" :aria-expanded="isOpen.toString()">
            <!-- Pulse Animation -->
            <span class="absolute inset-0 bg-green-400 rounded-sm opacity-25 animate-ping" aria-hidden="true"></span>

            <!-- Icon Container -->
            <span class="relative z-5 transition-transform duration-200" :class="isOpen ? 'rotate-90' : ''">
                <svg x-show="!isOpen" class="size-5 md:size-7" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z">
                    </path>
                </svg>
                <svg x-show="isOpen" class="size-6 md:size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </span>
        </button>
    </div>

    <script>
        function whatsApp() {
            return {
                isOpen: false,
                message: '',

                get canSend() {
                    return this.message.trim().length > 0;
                },

                toggle() {
                    this.isOpen = !this.isOpen;
                    if (this.isOpen) {
                        this.$nextTick(() => {
                            this.$refs.messageInput?.focus();
                        });
                    }
                },

                close() {
                    this.isOpen = false;
                },

                send() {
                    if (!this.canSend) return;

                    const whatsappUrl =
                        `https://wa.me/{{ preg_replace('/[^0-9]/', '', $number) }}?text=${encodeURIComponent(this.message.trim())}`;

                    window.open(whatsappUrl, '_blank', 'noopener,noreferrer');

                    this.message = '';
                    this.close();
                }
            }
        }
    </script>
@endif
