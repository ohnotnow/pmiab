<div>
    <livewire:command-palette />

    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Settings</flux:heading>
        <flux:modal.trigger name="create-token">
            <flux:button variant="primary" icon="plus" size="sm">Create token</flux:button>
        </flux:modal.trigger>
    </div>

    <div class="space-y-4">
        <flux:heading size="lg">API Tokens</flux:heading>
        <flux:text>Tokens authenticate with the API and inherit account permissions.</flux:text>

        @if ($newToken)
            <flux:callout color="amber" icon="key">
                <flux:callout.heading>New token created</flux:callout.heading>
                <flux:callout.text>
                    Copy this token now — it won't be shown again.
                    <code class="text-sm break-all select-all block mt-2">{{ $newToken }}</code>
                </flux:callout.text>
            </flux:callout>
        @endif

        @if ($tokens->count())
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Name</flux:table.column>
                    @if (auth()->user()->is_admin)
                        <flux:table.column>Owner</flux:table.column>
                    @endif
                    <flux:table.column>Created</flux:table.column>
                    <flux:table.column>Last used</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($tokens as $token)
                        <flux:table.row :key="$token->id">
                            <flux:table.cell variant="strong">{{ $token->name }}</flux:table.cell>
                            @if (auth()->user()->is_admin)
                                <flux:table.cell>{{ $token->tokenable->forenames }} {{ $token->tokenable->surname }}</flux:table.cell>
                            @endif
                            <flux:table.cell>{{ $token->created_at->format('d M Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $token->last_used_at?->format('d M Y H:i') ?? 'Never' }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:button size="xs" variant="danger" wire:click="revokeToken({{ $token->id }})" wire:confirm="Revoke this token? Any integrations using it will stop working.">Revoke</flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        @else
            <flux:text>No API tokens yet.</flux:text>
        @endif
    </div>

    <div class="space-y-4 mt-8">
        <flux:heading size="lg">API Documentation</flux:heading>
        <flux:text>All endpoints require a Bearer token in the Authorization header. The base URL is <code class="text-sm">{{ url('/api/v1') }}</code></flux:text>

        <flux:tab.group>
            <flux:tabs>
                <flux:tab name="curl">Curl</flux:tab>
                <flux:tab name="python">Python</flux:tab>
                <flux:tab name="powerbi">PowerBI</flux:tab>
            </flux:tabs>

            <flux:tab.panel name="curl">
                <div class="mt-4 space-y-6">
                    <div>
                        <flux:heading size="sm">List your projects</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/projects') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Get a single project</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/projects/1') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">List tasks for a project</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code># All tasks
curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/projects/1/tasks') }}

# Filter by status (backlog, todo, in_progress, done, blocked)
curl -H "Authorization: Bearer YOUR_TOKEN" \
  "{{ url('/api/v1/projects/1/tasks') }}?status=in_progress"</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">List risks for a project</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/projects/1/risks') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Get project activity</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/projects/1/activity') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Record a note or decision</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -X POST -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"type": "note", "description": "Spoke with stakeholders about timeline"}' \
  {{ url('/api/v1/projects/1/activity') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Update RAG status</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -X PATCH -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"rag_status": "amber", "reason": "Key dependency delayed"}' \
  {{ url('/api/v1/projects/1/rag-status') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Update task status</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>curl -X PATCH -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"status": "done"}' \
  {{ url('/api/v1/tasks/1/status') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Summary endpoints</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code># Dashboard overview
curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/summary/overview') }}

# At-risk projects and overdue tasks
curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/summary/at-risk') }}

# Activity from the past 7 days
curl -H "Authorization: Bearer YOUR_TOKEN" \
  {{ url('/api/v1/summary/weekly-changes') }}</code></pre>
                    </div>
                </div>
            </flux:tab.panel>

            <flux:tab.panel name="python">
                <div class="mt-4 space-y-6">
                    <div>
                        <flux:heading size="sm">Setup</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>import requests

BASE_URL = "{{ url('/api/v1') }}"
TOKEN = "YOUR_TOKEN"

headers = {
    "Authorization": f"Bearer {TOKEN}",
    "Content-Type": "application/json",
}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">List your projects</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>response = requests.get(f"{BASE_URL}/projects", headers=headers)
projects = response.json()["data"]

for project in projects:
    print(f"{project['name']} - RAG: {project['rag_status']}")</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">List tasks for a project</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>response = requests.get(
    f"{BASE_URL}/projects/1/tasks",
    headers=headers,
    params={"status": "in_progress"},
)
tasks = response.json()["data"]

for task in tasks:
    print(f"{task['title']} - {task['status_label']}")</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Update RAG status</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>response = requests.patch(
    f"{BASE_URL}/projects/1/rag-status",
    headers=headers,
    json={"rag_status": "amber", "reason": "Key dependency delayed"},
)
print(response.json())</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Record a note</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>response = requests.post(
    f"{BASE_URL}/projects/1/activity",
    headers=headers,
    json={"type": "note", "description": "Weekly check-in completed"},
)
print(response.json())</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Dashboard summary</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>response = requests.get(f"{BASE_URL}/summary/overview", headers=headers)
data = response.json()

print(f"Total projects: {data['total_projects']}")
print(f"RAG: {data['rag_counts']}")</code></pre>
                    </div>
                </div>
            </flux:tab.panel>

            <flux:tab.panel name="powerbi">
                <div class="mt-4 space-y-6">
                    <div>
                        <flux:text>To connect PowerBI to the API, use the Web data source with the following setup.</flux:text>
                    </div>

                    <div>
                        <flux:heading size="sm">Step 1: Create a new Web source</flux:heading>
                        <flux:text>In PowerBI Desktop, go to <strong>Get Data &gt; Web</strong> and select <strong>Advanced</strong>.</flux:text>
                    </div>

                    <div>
                        <flux:heading size="sm">Step 2: Configure the request</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>URL: {{ url('/api/v1/summary/overview') }}

HTTP request header:
  Authorization: Bearer YOUR_TOKEN</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Step 3: Transform the JSON</flux:heading>
                        <flux:text>PowerBI will open the Power Query Editor. Use <strong>Convert to Table</strong> and expand the columns you need.</flux:text>
                    </div>

                    <div>
                        <flux:heading size="sm">Useful endpoints for reporting</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>Dashboard overview:  {{ url('/api/v1/summary/overview') }}
At-risk projects:    {{ url('/api/v1/summary/at-risk') }}
Weekly changes:      {{ url('/api/v1/summary/weekly-changes') }}
All projects:        {{ url('/api/v1/projects') }}</code></pre>
                    </div>

                    <div>
                        <flux:heading size="sm">Power Query M example</flux:heading>
                        <pre class="mt-2 p-4 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm overflow-x-auto"><code>let
    Source = Json.Document(
        Web.Contents(
            "{{ url('/api/v1/summary/overview') }}",
            [Headers=[Authorization="Bearer YOUR_TOKEN"]]
        )
    ),
    Projects = Source[projects],
    AsTable = Table.FromList(Projects, Splitter.SplitByNothing()),
    Expanded = Table.ExpandRecordColumn(AsTable, "Column1",
        {"id", "name", "rag_status", "tasks_count", "is_overdue"})
in
    Expanded</code></pre>
                    </div>
                </div>
            </flux:tab.panel>
        </flux:tab.group>
    </div>

    <flux:modal name="create-token" flyout class="md:w-lg">
        <div class="space-y-6">
            <flux:heading size="lg">Create API Token</flux:heading>
            <flux:text>Give the token a descriptive name so you can identify it later.</flux:text>

            <flux:input wire:model="tokenName" label="Token name" placeholder="e.g. PowerBI, Claude Agent" />

            <div class="flex">
                <flux:spacer />
                <flux:button wire:click="createToken" variant="primary">Create token</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
