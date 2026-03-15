{{--
  Out-of-Office Generator (Unhinged Edition) — frontend-only Alpine.js tool.
  Three tones: Professional, Passive-Aggressive, Feral.
--}}
<div
    x-data="oooGenerator()"
    x-cloak
    class="space-y-6"
>
    {{-- Name --}}
    <div>
        <label for="ooo-name" class="block text-sm font-medium text-gray-700 mb-1">Your name</label>
        <input
            id="ooo-name"
            type="text"
            x-model="name"
            placeholder="e.g. Alex Johnson"
            class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
        />
    </div>

    {{-- Return date --}}
    <div>
        <label for="ooo-date" class="block text-sm font-medium text-gray-700 mb-1">Return date</label>
        <div class="flex items-center gap-3">
            <input
                id="ooo-date"
                type="date"
                x-model="returnDate"
                :disabled="unknownReturn"
                :class="unknownReturn ? 'opacity-50 cursor-not-allowed' : ''"
                class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            />
            <label class="flex items-center gap-1.5 text-sm text-gray-600 whitespace-nowrap cursor-pointer select-none">
                <input type="checkbox" x-model="unknownReturn" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                TBD
            </label>
        </div>
    </div>

    {{-- Backup contact --}}
    <div>
        <label for="ooo-backup" class="block text-sm font-medium text-gray-700 mb-1">Backup contact <span class="text-gray-400 font-normal">(optional)</span></label>
        <input
            id="ooo-backup"
            type="text"
            x-model="backup"
            placeholder="e.g. Jamie Smith (jamie@company.com)"
            class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
        />
    </div>

    {{-- Reason --}}
    <div>
        <span class="block text-sm font-medium text-gray-700 mb-2">Reason for absence</span>
        <div class="flex flex-wrap gap-2">
            <template x-for="r in reasons" :key="r.id">
                <button
                    type="button"
                    @click="reason = reason === r.id ? null : r.id"
                    :class="reason === r.id
                        ? 'bg-primary-600 text-white border-primary-600'
                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                    class="px-3 py-1.5 rounded-lg border text-sm font-medium transition-colors"
                    x-text="r.label"
                ></button>
            </template>
        </div>
    </div>

    {{-- Tone selector --}}
    <div>
        <span class="block text-sm font-medium text-gray-700 mb-2">Pick your vibe</span>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <template x-for="t in tones" :key="t.id">
                <button
                    type="button"
                    @click="tone = t.id"
                    :class="tone === t.id
                        ? t.activeClass
                        : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'"
                    class="px-4 py-3 rounded-xl border-2 text-sm font-medium transition-all text-center"
                >
                    <span class="block text-lg mb-0.5" x-text="t.emoji"></span>
                    <span x-text="t.label"></span>
                    <span class="block text-xs mt-0.5 font-normal opacity-75" x-text="t.hint"></span>
                </button>
            </template>
        </div>
    </div>

    {{-- Generate --}}
    <div class="flex items-center gap-3">
        <button
            type="button"
            @click="generate()"
            class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors"
        >
            Generate OOO
        </button>
        <button
            type="button"
            x-show="output"
            @click="generateAll()"
            class="inline-flex items-center px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
        >
            Generate all three
        </button>
    </div>

    {{-- Single output --}}
    <template x-if="output && !allOutputs">
        <div class="space-y-3">
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-semibold text-gray-500" x-text="toneLabel(tone)"></span>
                    <span class="text-xs px-2 py-0.5 rounded-full" :class="toneBadgeClass(tone)" x-text="toneTag(tone)"></span>
                </div>
                <div class="text-sm text-gray-800 whitespace-pre-wrap leading-relaxed" x-text="output"></div>
            </div>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="copyText(output)"
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    <span x-text="copied === 'single' ? 'Copied!' : 'Copy to clipboard'"></span>
                </button>
                <button
                    type="button"
                    @click="generate()"
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    Shuffle
                </button>
            </div>
        </div>
    </template>

    {{-- All three outputs --}}
    <template x-if="allOutputs">
        <div class="space-y-4">
            <template x-for="item in allOutputs" :key="item.tone">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-semibold text-gray-500" x-text="toneLabel(item.tone)"></span>
                        <span class="text-xs px-2 py-0.5 rounded-full" :class="toneBadgeClass(item.tone)" x-text="toneTag(item.tone)"></span>
                    </div>
                    <div class="text-sm text-gray-800 whitespace-pre-wrap leading-relaxed" x-text="item.text"></div>
                    <button
                        type="button"
                        @click="copyText(item.text, item.tone)"
                        class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                    >
                        <span x-text="copied === item.tone ? 'Copied!' : 'Copy'"></span>
                    </button>
                </div>
            </template>
        </div>
    </template>

    {{-- Empty state --}}
    <template x-if="!output && !allOutputs">
        <div class="text-center py-6 text-gray-400 text-sm rounded-xl border border-dashed border-gray-200">
            Fill in your details, pick a vibe, and hit <strong>Generate OOO</strong> to craft your auto-reply.
        </div>
    </template>

    {{-- Tip --}}
    <div class="rounded-xl p-4 text-sm bg-blue-50 border border-blue-200 text-blue-800">
        <span class="font-semibold">Tip:</span> Click <strong>Shuffle</strong> for a different version in the same tone, or <strong>Generate all three</strong> to compare professional vs passive-aggressive vs feral side by side.
    </div>
</div>

@push('scripts')
<script>
function oooGenerator() {
    function pick(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
    function pickN(arr, n) {
        const shuffled = [...arr].sort(() => Math.random() - 0.5);
        return shuffled.slice(0, Math.min(n, shuffled.length));
    }

    const reasons = [
        { id: 'holiday',      label: 'Holiday / Vacation' },
        { id: 'sick',         label: 'Sick Leave' },
        { id: 'mental',       label: 'Mental Health Day' },
        { id: 'conference',   label: 'Conference' },
        { id: 'parental',     label: 'Parental Leave' },
        { id: 'wedding',      label: 'Wedding' },
        { id: 'moving',       label: 'Moving House' },
        { id: 'jury',         label: 'Jury Duty' },
        { id: 'noyb',         label: 'None of Your Business' },
        { id: 'quit',         label: 'I Quit' },
    ];

    const tones = [
        { id: 'professional', label: 'Professional',       emoji: '\uD83D\uDC54', hint: 'HR-approved',          activeClass: 'bg-blue-600 text-white border-blue-600' },
        { id: 'passive',      label: 'Passive-Aggressive', emoji: '\uD83D\uDE42', hint: 'Technically fine',      activeClass: 'bg-amber-500 text-white border-amber-500' },
        { id: 'feral',        label: 'Feral',              emoji: '\uD83D\uDD25', hint: 'Absolutely unhinged',   activeClass: 'bg-red-600 text-white border-red-600' },
    ];

    // ── Professional templates ──────────────────────────────────────────
    const pro = {
        greetings: [
            'Thank you for your email.',
            'Thanks for reaching out.',
            'Thank you for your message.',
            'Hi there, thanks for getting in touch.',
        ],
        away: [
            'I am currently out of the office',
            'I\'m away from the office',
            'I am out of the office',
            'I\'m currently on leave',
        ],
        reasons: {
            holiday:    'on annual leave',
            sick:       'due to illness',
            mental:     'taking a personal day',
            conference: 'attending a conference',
            parental:   'on parental leave',
            wedding:    'for a wedding',
            moving:     'for a house move',
            jury:       'on jury duty',
            noyb:       'on leave',
            quit:       'and will not be returning',
        },
        returnPhrases: [
            'and will return on RETURN_DATE.',
            'and will be back on RETURN_DATE.',
            'returning on RETURN_DATE.',
            'with a return date of RETURN_DATE.',
        ],
        unknownReturn: [
            'and will return as soon as possible.',
            'with no fixed return date at this time.',
            'and my return date is yet to be confirmed.',
        ],
        backup: [
            'In my absence, please contact BACKUP_CONTACT for any urgent matters.',
            'For urgent enquiries, please reach out to BACKUP_CONTACT.',
            'If you need immediate assistance, BACKUP_CONTACT will be happy to help.',
            'Please direct any urgent requests to BACKUP_CONTACT while I\'m away.',
        ],
        noBackup: [
            'I will have limited access to email during this time.',
            'I will respond to your message upon my return.',
            'I\'ll get back to you as soon as I\'m back.',
        ],
        closings: [
            'Kind regards,',
            'Best regards,',
            'Many thanks,',
            'Warm regards,',
        ],
    };

    // ── Passive-aggressive templates ────────────────────────────────────
    const pa = {
        greetings: [
            'I see you\'ve emailed me.',
            'Your email has been received. Whether it will be read is another matter.',
            'Hello. I\'m impressed by your optimism in expecting a reply right now.',
            'Thanks for your email. I\'ll add it to the pile.',
            'Hi. Bold of you to assume I\'m available.',
            'Per my auto-reply that you may have missed the first time:',
            'Thank you for your email. I hope writing it brought you joy, because reading it will have to wait.',
        ],
        away: [
            'I am, perhaps unsurprisingly, not at my desk',
            'I am out of the office — yes, we do actually take leave',
            'I\'m currently away from my laptop, my Teams notifications, and my will to reply',
            'Contrary to popular belief, I am not available 24/7. I am currently out',
            'I\'m out of the office and yes, this was pre-approved',
        ],
        reasons: {
            holiday:    'because I have annual leave and I intend to use it',
            sick:       'because even I get sick sometimes',
            mental:     'on a mental health day, which I shouldn\'t have to justify',
            conference: 'at a conference that was on the calendar for three months',
            parental:   'on parental leave — a small human takes priority',
            wedding:    'for a wedding — mine, since you\'re curious',
            moving:     'because moving house is somehow a full-time job',
            jury:       'on jury duty, which is not optional, as I\'ve explained',
            noyb:       'for reasons that are, respectfully, none of your concern',
            quit:       'and, between us, I\'m never coming back',
        },
        returnPhrases: [
            'I will reluctantly return on RETURN_DATE.',
            'My calendar says I\'ll be back RETURN_DATE. My heart says otherwise.',
            'I am scheduled to return on RETURN_DATE, assuming nothing better comes up.',
            'I return RETURN_DATE. Please save your non-urgent emails for then. Or don\'t. I\'ll triage.',
        ],
        unknownReturn: [
            'When I\'ll return is yet to be determined. I\'ll keep you posted. Or I won\'t.',
            'My return date is TBD. I\'m sure you\'ll cope.',
            'I don\'t currently have a return date. Please direct your urgency elsewhere.',
        ],
        backup: [
            'If this truly cannot wait — and I mean truly — contact BACKUP_CONTACT. They\'ve been warned.',
            'For matters that are genuinely urgent (and not just "urgent" in your opinion), try BACKUP_CONTACT.',
            'BACKUP_CONTACT is covering for me, so please be nice to them. They didn\'t ask for this.',
            'You can try BACKUP_CONTACT, but if this could have been a Google search, maybe try that first.',
        ],
        noBackup: [
            'There is no backup contact because I am, apparently, irreplaceable. Your email can wait.',
            'I will not be checking email. If it\'s truly urgent, ask yourself: is it, though?',
            'I won\'t be monitoring my inbox. If the building is on fire, call 999, not me.',
        ],
        closings: [
            'Warm(ish) regards,',
            'Kind regards (mostly),',
            'Best,',
            'Regards, and I use that term loosely,',
            'Respectfully(ish),',
        ],
    };

    // ── Feral templates ─────────────────────────────────────────────────
    const fe = {
        greetings: [
            'LMAOOO you emailed me??',
            'Congrats! You\'ve reached the void.',
            'Beep boop. The human you are trying to reach has left the building.',
            'LOL hi. Guess what? I\'m not here.',
            '*automated air horn* YOU\'VE REACHED AN EMPTY DESK.',
            'Thank you for your email! Unfortunately, I have flung my laptop into the sea.',
            'Greetings, mortal. Your email has entered the queue. The queue is a bin.',
            'Hello! I have achieved the impossible: I am not working.',
            'Surprise! This inbox is unattended, like my mental health has been for months.',
            'You\'ve reached me! Just kidding. I\'m feral now.',
        ],
        away: [
            'I have left the building, the group chat, and possibly the country',
            'I am aggressively not working right now',
            'I\'m so out of office that I\'ve forgotten my password',
            'I have yeeted myself away from all professional responsibilities',
            'I am currently experiencing a total absence of corporate energy',
            'I have logged off in every sense — spiritually, digitally, and emotionally',
        ],
        reasons: {
            holiday:    'because the beach doesn\'t have Slack',
            sick:       'because my body has staged a formal protest',
            mental:     'because my brain filed a grievance and HR sided with it',
            conference: 'at a "conference" (I\'m at the hotel pool)',
            parental:   'because I made a tiny human and it needs constant supervision, unlike my inbox',
            wedding:    'because I\'m getting MARRIED and your email is not invited',
            moving:     'because I\'m moving house. My stuff is in boxes. My life is in shambles. It\'s fine.',
            jury:       'because the government literally summoned me. Take it up with them.',
            noyb:       'for none of your business, respectfully and disrespectfully',
            quit:       'because I QUIT, BABY. THIS IS MY LAST AUTO-REPLY AND I\'M MAKING IT COUNT.',
        },
        returnPhrases: [
            'Legend has it I\'ll return on RETURN_DATE. We shall see.',
            'I\'m allegedly coming back RETURN_DATE. Don\'t hold your breath.',
            'I return RETURN_DATE, at which point I will pretend to have read all of these.',
            'RETURN_DATE is the official return date. Emotionally, add another week.',
            'I\'ll be back RETURN_DATE. Until then, I am frolicking.',
        ],
        unknownReturn: [
            'When am I back? Unclear. Even to me. Especially to me.',
            'Return date: TBD. Could be Monday. Could be never. The universe will decide.',
            'My return is a mystery. Think of it as a personality trait.',
            'I have no return date. I have ascended.',
        ],
        backup: [
            'If someone is literally on fire, I guess you could try BACKUP_CONTACT. But are they though?',
            'BACKUP_CONTACT is technically my cover. Please only contact them if a literal asteroid is headed for the office.',
            'You can bother BACKUP_CONTACT if you want, but know that I will feel betrayed.',
            'In case of emergency — and I mean EMERGENCY — BACKUP_CONTACT exists. Use this power wisely.',
        ],
        noBackup: [
            'There is no backup. There is only chaos.',
            'Nobody is covering for me. I didn\'t ask anyone because I don\'t believe in burdening others with my emails.',
            'There\'s no emergency contact. If it\'s actually urgent, scream into the void. It\'s cathartic.',
            'I left no backup because I genuinely believe the world will survive without me for a bit. Probably.',
        ],
        closings: [
            'Sincerely unsorry,',
            'Gone feral,',
            'With absolutely no regrets,',
            'Warmth (from the sun, not this email),',
            'Unsubscribe,',
            'Logging off forever (or until Monday),',
            'Affectionately unbothered,',
            'Peace, love, and auto-replies,',
        ],
        extras: [
            '\n\nP.S. If you\'re my manager, this is a joke. Mostly.',
            '\n\nP.S. I will not be checking email, Slack, Teams, carrier pigeons, or smoke signals.',
            '\n\nP.S. This OOO was written by a tool on the internet, but every word is true.',
            '\n\nP.S. If you reply to this auto-reply, I will judge you.',
            '\n\nP.S. I scheduled 47 meetings for when I get back, so I\'m basically already dreading it.',
            '\n\nP.S. Yes, I set this auto-reply on purpose. No, I will not apologise.',
            '\n\nP.S. I\'m not checking email but I AM checking my ex\'s LinkedIn.',
            '\n\nP.S. Every time you email me, my OOO grows stronger.',
        ],
    };

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        return d.toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }

    function buildMessage(templates, ctx) {
        const greeting = pick(templates.greetings);
        const away = pick(templates.away);
        const reasonText = ctx.reason ? (templates.reasons[ctx.reason] || '') : '';

        let returnText;
        if (ctx.unknownReturn) {
            returnText = pick(templates.unknownReturn);
        } else if (ctx.returnDate) {
            returnText = pick(templates.returnPhrases).replace('RETURN_DATE', formatDate(ctx.returnDate));
        } else {
            returnText = pick(templates.unknownReturn);
        }

        let contactText;
        if (ctx.backup && ctx.backup.trim()) {
            contactText = pick(templates.backup).replace(/BACKUP_CONTACT/g, ctx.backup.trim());
        } else {
            contactText = pick(templates.noBackup);
        }

        const closing = pick(templates.closings);
        const nameStr = ctx.name ? ctx.name.trim() : 'Me';

        let body = greeting + '\n\n';
        body += away;
        if (reasonText) body += ' ' + reasonText;
        body += '. ';
        body += returnText + '\n\n';
        body += contactText + '\n\n';
        body += closing + '\n' + nameStr;

        if (templates.extras) {
            body += pick(templates.extras);
        }

        return body;
    }

    return {
        name: '',
        returnDate: '',
        unknownReturn: false,
        backup: '',
        reason: null,
        tone: 'professional',
        output: '',
        allOutputs: null,
        copied: null,
        reasons,
        tones,

        toneLabel(t) {
            const map = { professional: 'Professional', passive: 'Passive-Aggressive', feral: 'Feral' };
            return map[t] || t;
        },

        toneBadgeClass(t) {
            const map = {
                professional: 'bg-blue-100 text-blue-700',
                passive: 'bg-amber-100 text-amber-700',
                feral: 'bg-red-100 text-red-700',
            };
            return map[t] || '';
        },

        toneTag(t) {
            const map = { professional: 'HR-safe', passive: 'Use at own risk', feral: 'Do NOT send' };
            return map[t] || '';
        },

        getTemplates(t) {
            const map = { professional: pro, passive: pa, feral: fe };
            return map[t] || pro;
        },

        getContext() {
            return {
                name: this.name,
                returnDate: this.returnDate,
                unknownReturn: this.unknownReturn,
                backup: this.backup,
                reason: this.reason,
            };
        },

        generate() {
            this.allOutputs = null;
            this.output = buildMessage(this.getTemplates(this.tone), this.getContext());
        },

        generateAll() {
            const ctx = this.getContext();
            this.allOutputs = ['professional', 'passive', 'feral'].map(t => ({
                tone: t,
                text: buildMessage(this.getTemplates(t), ctx),
            }));
            this.output = this.allOutputs[0].text;
        },

        copyText(text, key) {
            navigator.clipboard.writeText(text);
            this.copied = key || 'single';
            setTimeout(() => this.copied = null, 2000);
        },
    };
}
</script>
@endpush
