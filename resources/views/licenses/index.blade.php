<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: { indigo: { 600: '#4f46e5' } }
            }
        }
    }
</script>
<script src="https://unpkg.com/lucide@latest"></script>

<div class="p-8 bg-[#f8fafc] min-h-screen font-sans antialiased text-slate-900">
    <div class="max-w-7xl mx-auto"> <!-- Élargi à 7xl pour accommoder l'email -->

        <!-- Header -->
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-black uppercase italic tracking-tighter text-slate-900">
                    Master <span class="text-indigo-600">Keygen</span>
                </h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-400 mt-1">Gestionnaire de licences & CRM Client</p>
            </div>
            <div class="bg-indigo-50 px-4 py-2 rounded-2xl border border-indigo-100">
                <span class="text-[10px] font-black uppercase text-indigo-600 tracking-widest">Total : {{ $licenses->count() }} Licences</span>
            </div>
        </div>

        <!-- Formulaire de génération -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.04)] mb-12 border border-slate-50">
            <h2 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Enregistrer un nouveau client
            </h2>

            <form action="{{ route('licenses.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                @csrf
                <div class="md:col-span-1">
                    <label class="text-[10px] font-black uppercase ml-2 text-slate-500 mb-2 block">Client</label>
                    <input type="text" name="customer_name" required class="w-full h-14 px-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white transition-all font-bold text-sm outline-none shadow-sm" placeholder="Nom du Restaurant">
                </div>

                <div class="md:col-span-1">
                    <label class="text-[10px] font-black uppercase ml-2 text-slate-500 mb-2 block">Email Contact</label>
                    <input type="email" name="customer_email" required class="w-full h-14 px-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white transition-all font-bold text-sm outline-none shadow-sm" placeholder="email@client.com">
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase ml-2 text-slate-500 mb-2 block">Pack</label>
                    <select name="product_type" class="w-full h-14 px-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white transition-all font-bold text-sm outline-none shadow-sm appearance-none">
                        <option value="LITE">🚀 LITE</option>
                        <option value="PRO" selected>💎 PRO</option>
                        <option value="ULTRA">👑 ULTRA</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase ml-2 text-slate-500 mb-2 block">Expiration</label>
                    <input type="date" name="expiry_date" required value="{{ date('Y-m-d', strtotime('+1 year')) }}" class="w-full h-14 px-5 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white transition-all font-bold text-sm outline-none shadow-sm">
                </div>

                <button type="submit" class="group h-14 bg-slate-900 text-white rounded-2xl font-black uppercase italic hover:bg-indigo-600 transition-all flex items-center justify-center gap-3 shadow-xl shadow-slate-200 overflow-hidden">
                    <span>Générer</span>
                    <i data-lucide="zap" class="w-4 h-4 group-hover:animate-bounce"></i>
                </button>
            </form>
        </div>

        <!-- Liste des clés -->
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.02)] border border-slate-50 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="text-[10px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="p-6 border-b border-slate-50">Client & Contact</th>
                    <th class="p-6 border-b border-slate-50 text-center">Type</th>
                    <th class="p-6 border-b border-slate-50">Sécurité (Clé & HMAC)</th>
                    <th class="p-6 border-b border-slate-50">Validité</th>
                    <th class="p-6 border-b border-slate-50 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                @foreach($licenses as $license)
                    <tr class="hover:bg-indigo-50/30 transition-colors group">
                        <td class="p-6">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 font-black group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    {{ substr($license->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-black text-slate-700 text-sm italic uppercase tracking-tighter leading-none">{{ $license->customer_name }}</p>
                                    <p class="text-[10px] font-medium text-slate-400 mt-1 flex items-center gap-1">
                                        <i data-lucide="mail" class="w-2 h-2"></i> {{ $license->customer_email }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 text-center">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black tracking-widest border {{ $license->product_type == 'ULTRA' ? 'bg-amber-50 text-amber-600 border-amber-100' : 'bg-indigo-50 text-indigo-600 border-indigo-100' }}">
                                {{ $license->product_type }}
                            </span>
                        </td>
                        <td class="p-6">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 group/key">
                                    <code class="text-indigo-600 font-mono font-bold text-xs bg-indigo-50/50 px-2 py-0.5 rounded">{{ $license->license_key }}</code>
                                    <button onclick="copy('{{ $license->license_key }}')" class="opacity-0 group-hover/key:opacity-100 p-1 hover:bg-white rounded transition-all">
                                        <i data-lucide="copy" class="w-3 h-3 text-slate-400 hover:text-indigo-600"></i>
                                    </button>
                                </div>
                                <p class="text-[8px] font-mono text-slate-300 break-all max-w-[180px] leading-tight italic truncate">
                                    {{ $license->hmac_signature }}
                                </p>
                            </div>
                        </td>
                        <td class="p-6">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-slate-700">{{ \Carbon\Carbon::parse($license->expiry_date)->format('d M Y') }}</span>
                                <div class="flex items-center gap-1 mt-1">
                                    <div class="w-12 h-1 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-500" style="width: 70%"></div>
                                    </div>
                                    <span class="text-[8px] font-bold text-slate-400 uppercase">{{ now()->diffInDays($license->expiry_date) }} Jours</span>
                                </div>
                            </div>
                        </td>
                        <td class="p-6 text-right space-x-1">
                            <!-- Bouton WhatsApp -->
                            <a href="https://wa.me/{{ $license->phone }}?text=Bonjour, voici votre clé : {{ $license->license_key }}" target="_blank" class="inline-flex p-3 bg-slate-50 text-slate-400 rounded-xl hover:bg-emerald-500 hover:text-white transition-all shadow-sm">
                                <i data-lucide="message-circle" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('licenses.destroy', $license) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button class="p-3 bg-slate-50 text-slate-400 rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
    function copy(text) {
        navigator.clipboard.writeText(text);
        // On pourrait ajouter un toast ici pour plus de pro
    }
</script>
