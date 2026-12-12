<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-sans font-bold text-xl text-carbon dark:text-[#F4F3EB] leading-tight flex items-center gap-2.5">
                <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="6" cy="12" r="2.5"/><circle cx="17" cy="6" r="2.5"/><circle cx="17" cy="18" r="2.5"/>
                    <path stroke-linecap="round" d="M8.2 10.8 14.8 7.2M8.2 13.2l6.6 3.6"/>
                </svg>
                {{ __('Interactive Knowledge Graph') }}
            </h2>

            <div class="flex items-center gap-3">
                <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted dark:text-[#9A9688]">Click to inspect &middot; Double-click to open</span>
                <a href="{{ route('notes.index') }}" class="px-3.5 py-1.5 rounded border border-hairline dark:border-desk-rule bg-rag dark:bg-desk text-xs font-medium text-ink-body dark:text-[#C5C1B4] hover:border-[#9E9B8E] transition">
                    &larr; Back to Notes
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Vis.js Network CDN for 2D Physics Graph -->
    <script src="https://unpkg.com/vis-network/standalone/umd/vis-network.min.js"></script>

    <div
        x-data="{
            loading: true,
            error: null,
            empty: false,
            notebookFilter: '',
            tagFilter: '',
            includeTags: true,
            physicsEnabled: true,
            searchNode: '',
            selectedNode: null,
            rawNodes: [],
            rawEdges: [],
            network: null,
            nodesDataSet: null,
            edgesDataSet: null,
            styleNode(node, isDark) {
                if (node.group === 'tags') {
                    return {
                        id: node.id,
                        label: node.label,
                        shape: 'box',
                        margin: { top: 5, bottom: 5, left: 10, right: 10 },
                        borderWidth: 1.25,
                        shapeProperties: { borderRadius: 5 },
                        color: isDark
                            ? {
                                background: '#2A2316',
                                border: '#E7A95C',
                                highlight: { background: '#42351E', border: '#F5C47D' },
                                hover: { background: '#362B1A', border: '#F5C47D' }
                            }
                            : {
                                background: '#FCF2E2',
                                border: '#B05D0A',
                                highlight: { background: '#E7A95C', border: '#853E0D' },
                                hover: { background: '#F7E2C1', border: '#853E0D' }
                            },
                        font: {
                            color: isDark ? '#F7F6EE' : '#181816',
                            size: 13,
                            face: 'Fira Code, monospace',
                            strokeWidth: 0
                        }
                    };
                }

                const baseColor = node._baseColor || '#C73827';
                const canvasBg = isDark ? '#141412' : '#F3F1E6';
                return {
                    id: node.id,
                    label: node.label,
                    shape: 'dot',
                    size: node.size || 20,
                    borderWidth: 2,
                    color: isDark
                        ? {
                            background: baseColor,
                            border: canvasBg,
                            highlight: { background: '#E05240', border: '#F4F3EB' },
                            hover: { background: baseColor, border: '#F4F3EB' }
                        }
                        : {
                            background: baseColor,
                            border: canvasBg,
                            highlight: { background: '#C73827', border: '#0C0C0B' },
                            hover: { background: baseColor, border: '#0C0C0B' }
                        },
                    font: {
                        color: isDark ? '#F4F3EB' : '#111110',
                        size: 14,
                        face: 'Heebo, system-ui, sans-serif',
                        strokeWidth: 4,
                        strokeColor: canvasBg
                    }
                };
            },
            styleEdge(edge, isDark) {
                const isLink = !!edge._isLink;
                if (isLink) {
                    return {
                        id: edge.id,
                        title: edge.title || 'Linked cards',
                        width: edge.width || 2,
                        color: isDark
                            ? { color: '#E05240', highlight: '#F27D6D', hover: '#F27D6D', opacity: 0.85 }
                            : { color: '#C73827', highlight: '#A92D1F', hover: '#A92D1F', opacity: 0.78 }
                    };
                }
                return {
                    id: edge.id,
                    color: isDark
                        ? { color: '#444137', highlight: '#E7A95C', hover: '#E7A95C', opacity: 0.85 }
                        : { color: '#B5B1A3', highlight: '#853E0D', hover: '#853E0D', opacity: 0.8 }
                };
            },
            togglePhysics() {
                this.physicsEnabled = !this.physicsEnabled;
                if (this.network) {
                    this.network.setOptions({ physics: { enabled: this.physicsEnabled } });
                }
            },
            updateTheme(isDark) {
                if (!this.network || !this.nodesDataSet || !this.edgesDataSet) return;
                this.nodesDataSet.update(this.rawNodes.map(n => this.styleNode(n, isDark)));
                this.edgesDataSet.update(this.rawEdges.map(e => this.styleEdge(e, isDark)));
                this.network.setOptions({
                    nodes: {
                        font: {
                            color: isDark ? '#F4F3EB' : '#111110',
                            size: 14,
                            face: 'Heebo, system-ui, sans-serif',
                            strokeWidth: 4,
                            strokeColor: isDark ? '#141412' : '#F3F1E6'
                        }
                    }
                });
                this.network.redraw();
            },
            fetchAndRender() {
                this.loading = true;
                this.error = null;
                this.selectedNode = null;

                if (typeof window.vis === 'undefined') {
                    this.loading = false;
                    this.error = 'Graph visualization library (vis-network) could not load. Check your network connection and retry.';
                    return;
                }

                const params = new URLSearchParams();
                if (this.notebookFilter) params.set('notebook', this.notebookFilter);
                if (this.tagFilter) params.set('tag', this.tagFilter);
                params.set('include_tags', this.includeTags ? '1' : '0');

                const url = '{{ route('graph.data') }}?' + params.toString();

                fetch(url)
                    .then(res => {
                        if (!res.ok) throw new Error('Failed to load graph data');
                        return res.json();
                    })
                    .then(data => {
                        this.loading = false;
                        const isDark = document.documentElement.classList.contains('dark');

                        this.rawNodes = (data.nodes || []).map(n => ({
                            ...n,
                            _baseColor: typeof n.color === 'string' ? n.color : '#C73827'
                        }));
                        this.rawEdges = (data.edges || []).map((e, idx) => ({
                            ...e,
                            id: e.id || ('edge_' + idx),
                            _isLink: (e.width || 1) >= 2
                        }));

                        this.empty = this.rawNodes.length === 0;
                        if (this.empty) {
                            if (this.network) {
                                this.network.destroy();
                                this.network = null;
                            }
                            return;
                        }

                        const container = document.getElementById('knowledge-graph-canvas');
                        this.nodesDataSet = new vis.DataSet(
                            this.rawNodes.map(n => ({ ...n, ...this.styleNode(n, isDark) }))
                        );
                        this.edgesDataSet = new vis.DataSet(
                            this.rawEdges.map(e => ({ ...e, ...this.styleEdge(e, isDark) }))
                        );
                        const graphData = {
                            nodes: this.nodesDataSet,
                            edges: this.edgesDataSet
                        };

                        const options = {
                            nodes: {
                                font: {
                                    color: isDark ? '#F4F3EB' : '#111110',
                                    size: 14,
                                    face: 'Heebo, system-ui, sans-serif',
                                    strokeWidth: 4,
                                    strokeColor: isDark ? '#141412' : '#F3F1E6'
                                },
                                shadow: false
                            },
                            edges: {
                                smooth: { type: 'continuous' }
                            },
                            physics: {
                                enabled: this.physicsEnabled,
                                solver: 'forceAtlas2Based',
                                forceAtlas2Based: {
                                    gravitationalConstant: -35,
                                    centralGravity: 0.015,
                                    springLength: 100,
                                    springConstant: 0.08
                                }
                            },
                            interaction: {
                                hover: true,
                                zoomView: true,
                                tooltipDelay: 120
                            }
                        };

                        if (this.network) {
                            this.network.destroy();
                        }

                        this.network = new vis.Network(container, graphData, options);

                        this.network.on('click', (params) => {
                            if (params.nodes.length > 0) {
                                const nodeId = params.nodes[0];
                                this.selectedNode = this.rawNodes.find(n => n.id === nodeId) || null;
                            } else {
                                this.selectedNode = null;
                            }
                        });

                        this.network.on('doubleClick', (params) => {
                            if (params.nodes.length > 0) {
                                const nodeId = params.nodes[0];
                                if (nodeId.startsWith('note_')) {
                                    window.location.href = '/notes/' + nodeId.replace('note_', '');
                                } else if (nodeId.startsWith('tag_')) {
                                    const tagNode = this.rawNodes.find(n => n.id === nodeId);
                                    if (tagNode?.tag_name) {
                                        window.location.href = '{{ route('notes.index') }}?tag=' + encodeURIComponent(tagNode.tag_name);
                                    }
                                }
                            }
                        });
                    })
                    .catch(err => {
                        this.loading = false;
                        this.error = err.message || 'Unable to load knowledge graph.';
                    });
            },
            focusNodeBySearch() {
                const term = this.searchNode.trim().toLowerCase();
                if (!term || !this.network) return;
                const match = this.rawNodes.find(n => (n.full_title || n.label || '').toLowerCase().includes(term));
                if (match) {
                    this.selectedNode = match;
                    this.network.selectNodes([match.id]);
                    this.network.focus(match.id, { scale: 1.2, animation: { duration: 400 } });
                }
            }
        }"
        x-init="fetchAndRender()"
        @theme-changed.window="updateTheme($event.detail.isDark)"
        class="py-8 min-h-screen transition-colors duration-200"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <!-- Notebook Color Legend -->
            @if ($notebooks->isNotEmpty())
                <div class="flex flex-wrap items-center gap-4 px-4 py-2.5 rounded-md border border-hairline dark:border-desk-rule bg-rag dark:bg-desk-card font-mono text-[11px]">
                    <span class="uppercase tracking-wider text-ink-muted dark:text-[#9A9688]">Legend:</span>
                    <span class="inline-flex items-center gap-1.5 text-ink-body dark:text-[#C5C1B4]">
                        <span class="w-2.5 h-2.5 rounded-full bg-vermilion"></span> General Notes
                    </span>
                    @foreach ($notebooks as $nb)
                        <span class="inline-flex items-center gap-1.5 text-ink-body dark:text-[#C5C1B4]">
                            <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $nb->hexColor() }}"></span>
                            {{ $nb->iconEmoji() }} {{ $nb->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Graph Container Box -->
            <div class="bg-rag dark:bg-desk-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule shadow-[0_12px_28px_rgba(24,24,27,0.08)] overflow-hidden relative">

                <!-- Loading Spinner -->
                <div x-show="loading" class="absolute inset-0 z-20 bg-rag/85 dark:bg-desk-card/85 flex items-center justify-center">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-vermilion dark:text-vermilion-dark animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="font-mono text-xs uppercase tracking-wider text-carbon dark:text-[#F4F3EB]">Building Knowledge Graph...</span>
                    </div>
                </div>

                <!-- Canvas Controls Header -->
                <div class="p-4 border-b border-hairline dark:border-desk-rule flex flex-wrap items-center justify-between gap-4 bg-rag-deep dark:bg-desk-elevated">
                    <div class="flex flex-wrap items-center gap-4 font-mono text-[11px] uppercase tracking-wider">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-vermilion dark:bg-vermilion-dark"></span>
                            <span class="text-ink-body dark:text-[#C5C1B4]">Notes (size = connections)</span>
                        </div>
                        <label class="inline-flex items-center gap-1.5 cursor-pointer text-ink-body dark:text-[#C5C1B4]">
                            <input type="checkbox" x-model="includeTags" @change="fetchAndRender()" class="rounded border-[#9E9B8E] text-vermilion focus:ring-vermilion">
                            <span>Show #Tags</span>
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <select
                            x-model="notebookFilter"
                            @change="fetchAndRender()"
                            class="text-xs rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] py-1.5 pl-2.5 pr-7 font-medium focus:border-vermilion"
                        >
                            <option value="">All Notebooks</option>
                            @foreach ($notebooks as $nb)
                                <option value="{{ $nb->id }}">{{ $nb->iconEmoji() }} {{ $nb->name }}</option>
                            @endforeach
                        </select>

                        @if ($tags->isNotEmpty())
                            <select
                                x-model="tagFilter"
                                @change="fetchAndRender()"
                                class="text-xs rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] py-1.5 pl-2.5 pr-7 font-mono focus:border-vermilion"
                            >
                                <option value="">All #Tags</option>
                                @foreach ($tags as $tagItem)
                                    <option value="{{ $tagItem['name'] }}">#{{ $tagItem['name'] }} ({{ $tagItem['count'] }})</option>
                                @endforeach
                            </select>
                        @endif

                        <input
                            type="text"
                            x-model="searchNode"
                            @keydown.enter.prevent="focusNodeBySearch()"
                            placeholder="Find node..."
                            class="text-xs rounded border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] placeholder:text-ink-muted py-1.5 px-2.5 w-36 focus:border-vermilion"
                        />

                        <button
                            @click="togglePhysics()"
                            type="button"
                            :class="physicsEnabled ? 'bg-rag dark:bg-desk text-carbon dark:text-[#F4F3EB]' : 'bg-brass-mid border-brass-border text-carbon'"
                            class="px-3 py-1.5 rounded border border-[#9E9B8E] dark:border-desk-rule text-xs font-medium hover:border-vermilion transition"
                        >
                            <span x-text="physicsEnabled ? 'Freeze Layout' : 'Resume Physics'"></span>
                        </button>

                        <button
                            @click="if (network) network.fit()"
                            type="button"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-[#9E9B8E] dark:border-desk-rule bg-rag dark:bg-desk text-xs font-medium text-carbon dark:text-[#F4F3EB] hover:border-vermilion transition"
                        >
                            Reset Zoom
                        </button>
                    </div>
                </div>

                <!-- Error State -->
                <div x-show="error" x-cloak class="p-12 text-center">
                    <p class="text-sm font-semibold text-vermilion dark:text-vermilion-dark" x-text="error"></p>
                    <button type="button" @click="fetchAndRender()" class="mt-4 px-4 py-2 rounded bg-vermilion text-[#FAF7F0] text-xs font-medium">Retry</button>
                </div>

                <!-- Empty State -->
                <div x-show="!loading && !error && empty" x-cloak class="p-16 text-center">
                    <h3 class="text-lg font-sans font-bold text-carbon dark:text-[#F4F3EB]">No notes to visualize yet</h3>
                    <p class="font-serif text-sm text-ink-body dark:text-[#C5C1B4] mt-1.5 mb-6">Create a few notes and let AI tag and link them to grow your graph.</p>
                    <a href="{{ route('notes.create') }}" class="inline-flex items-center px-5 py-2.5 rounded bg-vermilion hover:bg-vermilion-hover text-[#FAF7F0] text-sm font-medium transition">
                        + Create Note
                    </a>
                </div>

                <!-- Graph Canvas Height 600px -->
                <div x-show="!error && !empty" id="knowledge-graph-canvas" class="w-full h-[600px] bg-[#F3F1E6] dark:bg-desk"></div>

                <!-- Selected Node Inspector Card -->
                <div
                    x-show="selectedNode"
                    x-cloak
                    class="absolute bottom-4 right-4 z-10 w-80 max-w-[calc(100%-2rem)] ruled-card rounded-lg border border-[#9E9B8E] dark:border-desk-rule shadow-[0_14px_32px_rgba(24,24,27,0.16)] p-4"
                >
                    <div class="flex items-start justify-between gap-2 pb-2 mb-2 border-b border-hairline dark:border-desk-rule">
                        <span
                            class="text-[10.5px] font-mono uppercase tracking-wider px-2 py-0.5 rounded border"
                            :class="selectedNode?.group === 'notes' ? 'bg-[#FBF2F0] text-vermilion border-vermilion/40 dark:bg-[#2A1916] dark:text-vermilion-dark' : 'bg-[#FCF2E2] text-[#853E0D] border-brass-mid dark:bg-[#2B2113] dark:text-brass-mid'"
                            x-text="selectedNode?.group === 'notes' ? (selectedNode?.notebook || 'Note') : 'Tag'"
                        ></span>
                        <button type="button" @click="selectedNode = null" class="text-ink-muted hover:text-carbon dark:hover:text-[#F4F3EB] text-sm leading-none px-1">&times;</button>
                    </div>

                    <h4 class="font-sans font-bold text-carbon dark:text-[#F4F3EB] text-sm mt-1" x-text="selectedNode?.full_title || selectedNode?.label"></h4>

                    <template x-if="selectedNode?.group === 'notes'">
                        <div>
                            <div class="font-mono text-[10.5px] text-ink-muted dark:text-[#9A9688] mt-1 tabular-nums">
                                CARD #<span x-text="selectedNode?.short_code"></span> &middot; <span x-text="selectedNode?.link_count ?? 0"></span> linked card(s)
                            </div>
                            <p class="font-serif text-xs text-ink-body dark:text-[#C5C1B4] mt-1.5 line-clamp-3 leading-relaxed" x-text="selectedNode?.summary"></p>
                            <a :href="'/notes/' + selectedNode?.note_id" class="mt-3 inline-flex items-center gap-1 text-xs font-mono text-vermilion dark:text-vermilion-dark hover:underline">
                                Open Card &rarr;
                            </a>
                        </div>
                    </template>

                    <template x-if="selectedNode?.group === 'tags'">
                        <div class="mt-3">
                            <a :href="'{{ route('notes.index') }}?tag=' + encodeURIComponent(selectedNode?.tag_name || '')" class="inline-flex items-center gap-1 text-xs font-mono text-brass-border dark:text-brass-mid hover:underline">
                                View Notes with <span x-text="selectedNode?.label"></span> &rarr;
                            </a>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
