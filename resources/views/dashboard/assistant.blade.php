@extends('layouts.app')

@section('title', 'AI Assistant')

@section('content')
<div class="max-w-[900px] mx-auto">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">AI Assistant</h1>
        <p class="text-slate-400 mt-1">Tanya seputar Arsipin atau data surat Anda, AI Assistant akan membantu menjawabnya!</p>
    </div>

    <div class="bg-[#131a2e] border border-slate-800 rounded-[24px] flex flex-col h-[calc(100vh-15rem)] min-h-[460px] overflow-hidden">

        {{-- Pesan --}}
        <div id="chatLog" class="flex-1 overflow-y-auto p-6 space-y-4"></div>

        {{-- Pertanyaan cepat --}}
        <div id="chips" class="px-6 pb-3 flex flex-wrap gap-2"></div>

        {{-- Input --}}
        <form id="chatForm" class="border-t border-slate-800 p-4 flex gap-3">
            <input id="chatInput" type="text" maxlength="200" autocomplete="off"
                placeholder="Ketik pertanyaan, contoh: berapa surat masuk bulan ini?"
                class="flex-1 px-4 py-3 border border-slate-700 rounded-xl bg-[#0f1629] text-slate-100 placeholder-slate-500 focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 outline-none text-sm">
            <button type="submit" id="chatSend"
                class="bg-blue-600 text-white font-bold px-6 rounded-xl shadow-lg shadow-blue-900/40 hover:bg-blue-500 active:scale-[0.98] transition-all text-sm">
                Kirim
            </button>
        </form>
    </div>
</div>

<script>
    const askUrl  = @json(route('assistant.ask'));
    const csrf    = @json(csrf_token());
    const log     = document.getElementById('chatLog');
    const chipBox = document.getElementById('chips');
    const form    = document.getElementById('chatForm');
    const input   = document.getElementById('chatInput');
    const sendBtn = document.getElementById('chatSend');

    function addMessage(role, text) {
        const row = document.createElement('div');
        row.className = 'flex ' + (role === 'user' ? 'justify-end' : 'justify-start');

        const bubble = document.createElement('div');
        bubble.className = 'max-w-[85%] px-4 py-3 rounded-2xl text-sm leading-relaxed whitespace-pre-line break-words ' +
            (role === 'user'
                ? 'bg-blue-600 text-white rounded-br-md'
                : 'bg-[#0f1629] border border-slate-700 text-slate-200 rounded-bl-md');
        bubble.textContent = text; // textContent: aman dari HTML injection

        row.appendChild(bubble);
        log.appendChild(row);
        log.scrollTop = log.scrollHeight;
        return row;
    }

    function renderChips(list) {
        chipBox.innerHTML = '';
        list.forEach(text => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = text;
            b.className = 'px-3 py-1.5 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 hover:border-blue-500 hover:text-white hover:bg-blue-600/10 transition-all';
            b.onclick = () => send(text);
            chipBox.appendChild(b);
        });
    }

    async function send(text) {
        text = (text || '').trim();
        if (!text) return;

        addMessage('user', text);
        input.value = '';
        sendBtn.disabled = true;

        const typing = addMessage('bot', 'Mengetik...');

        try {
            const res = await fetch(askUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ message: text }),
            });

            if (!res.ok) throw new Error('HTTP ' + res.status);

            const data = await res.json();
            typing.remove();
            addMessage('bot', data.reply);
            if (Array.isArray(data.chips)) renderChips(data.chips);
        } catch (e) {
            typing.remove();
            addMessage('bot', 'Maaf, terjadi kesalahan saat menghubungi server. Coba muat ulang halaman, lalu tanyakan lagi.');
        } finally {
            sendBtn.disabled = false;
            input.focus();
        }
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        send(input.value);
    });

    // Pesan pembuka
    addMessage('bot', 'Halo! Saya Asisten Arsipin. Saya bisa menjelaskan cara memakai Arsipin dan menghitung data surat Anda langsung dari database.\n\nPilih pertanyaan cepat di bawah, atau ketik "bantuan" untuk melihat daftar topik.');
    renderChips(@json($chips));
    input.focus();
</script>
@endsection