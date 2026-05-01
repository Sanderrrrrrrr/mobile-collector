<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Number Collector</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:     #0e0e0e;
            --paper:   #f5f2eb;
            --accent:  #d94f2b;
            --muted:   #8a8478;
            --border:  #d5d0c5;
            --card:    #fffdf8;
            --success: #2e7d4f;
        }

        body {
            font-family: 'Syne', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ── Header ── */
        header {
            border-bottom: 2px solid var(--ink);
            padding: 1.25rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--accent);
            display: inline-block;
        }
        .count-badge {
            font-family: 'DM Mono', monospace;
            font-size: 0.8rem;
            background: var(--ink);
            color: var(--paper);
            padding: 4px 12px;
            border-radius: 999px;
        }

        /* ── Layout ── */
        .layout {
            display: grid;
            grid-template-columns: 420px 1fr;
            min-height: calc(100vh - 65px);
        }

        /* ── Left panel ── */
        .panel-left {
            border-right: 2px solid var(--ink);
            padding: 2.5rem 2rem;
            position: sticky;
            top: 0;
            height: calc(100vh - 65px);
            overflow-y: auto;
        }
        .panel-title {
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }
        .panel-title span { color: var(--accent); }
        .panel-sub {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 400;
            margin-bottom: 2rem;
            line-height: 1.5;
        }

        /* ── Form ── */
        .form-group { margin-bottom: 1.25rem; }
        label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            color: var(--muted);
        }
        input[type="text"], input[type="tel"] {
            width: 100%;
            padding: 0.85rem 1rem;
            font-family: 'DM Mono', monospace;
            font-size: 1rem;
            border: 2px solid var(--border);
            border-radius: 6px;
            background: var(--card);
            color: var(--ink);
            transition: border-color 0.15s;
            outline: none;
        }
        input:focus { border-color: var(--ink); }
        input.error { border-color: var(--accent); }

        .error-msg {
            color: var(--accent);
            font-size: 0.8rem;
            margin-top: 0.4rem;
            font-family: 'DM Mono', monospace;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: var(--ink);
            color: var(--paper);
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background 0.15s, transform 0.1s;
        }
        .btn-submit:hover { background: var(--accent); }
        .btn-submit:active { transform: scale(0.98); }

        /* ── Alert ── */
        .alert {
            padding: 0.85rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            font-family: 'DM Mono', monospace;
            border: 1.5px solid;
        }
        .alert-success {
            background: #edf7f1;
            border-color: var(--success);
            color: var(--success);
        }

        /* ── Right panel ── */
        .panel-right {
            padding: 2.5rem 2rem;
        }
        .section-header {
            display: flex;
            align-items: baseline;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1.5px solid var(--border);
        }
        .section-title {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .section-count {
            font-family: 'DM Mono', monospace;
            font-size: 0.8rem;
            color: var(--muted);
        }

        /* ── Entries table ── */
        .entries-list { display: flex; flex-direction: column; gap: 10px; }

        .entry-card {
            background: var(--card);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            display: grid;
            grid-template-columns: 1fr auto auto;
            align-items: center;
            gap: 1rem;
            transition: border-color 0.15s;
        }
        .entry-card:hover { border-color: var(--ink); }

        .entry-info { min-width: 0; }
        .entry-number {
            font-family: 'DM Mono', monospace;
            font-size: 1.05rem;
            font-weight: 500;
            letter-spacing: 0.02em;
        }
        .entry-name {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 2px;
        }
        .entry-time {
            font-family: 'DM Mono', monospace;
            font-size: 0.75rem;
            color: var(--muted);
            white-space: nowrap;
        }

        .btn-delete {
            background: none;
            border: 1.5px solid var(--border);
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 0.75rem;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-delete:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }
        .empty-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.4;
        }
        .empty-state p { font-size: 0.9rem; line-height: 1.6; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .layout { grid-template-columns: 1fr; }
            .panel-left {
                position: static;
                height: auto;
                border-right: none;
                border-bottom: 2px solid var(--ink);
            }
            .entry-card { grid-template-columns: 1fr auto; }
            .entry-time { display: none; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <span class="logo-dot"></span>
        MobileCollect
    </div>
    <span class="count-badge">{{ $numbers->count() }} {{ Str::plural('entry', $numbers->count()) }}</span>
</header>

<div class="layout">

    {{-- ── Left: Form ── --}}
    <aside class="panel-left">
        <h1 class="panel-title">Submit your<br><span>mobile</span><br>number.</h1>
        <p class="panel-sub">Fill in the form below and your number will appear instantly in the list.</p>

        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif

        <form action="{{ route('mobile.store') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="name">Name (optional)</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="e.g. Juan dela Cruz"
                    value="{{ old('name') }}"
                    class="{{ $errors->has('name') ? 'error' : '' }}"
                >
                @error('name')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="mobile_number">Mobile Number *</label>
                <input
                    type="tel"
                    id="mobile_number"
                    name="mobile_number"
                    placeholder="e.g. +63 912 345 6789"
                    value="{{ old('mobile_number') }}"
                    class="{{ $errors->has('mobile_number') ? 'error' : '' }}"
                    required
                >
                @error('mobile_number')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-submit">Submit Number →</button>
        </form>
    </aside>

    {{-- ── Right: Submissions list ── --}}
    <main class="panel-right">
        <div class="section-header">
            <span class="section-title">Submissions</span>
            <span class="section-count">{{ $numbers->count() }} total</span>
        </div>

        @if($numbers->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>No submissions yet.<br>Be the first to submit a number!</p>
            </div>
        @else
            <div class="entries-list">
                @foreach($numbers as $entry)
                    <div class="entry-card">
                        <div class="entry-info">
                            <div class="entry-number">{{ $entry->mobile_number }}</div>
                            @if($entry->name)
                                <div class="entry-name">{{ $entry->name }}</div>
                            @else
                                <div class="entry-name">Anonymous</div>
                            @endif
                        </div>
                        <span class="entry-time">{{ $entry->created_at->diffForHumans() }}</span>
                        <form action="{{ route('mobile.destroy', $entry) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Delete this entry?')">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

</div>

</body>
</html>
