@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')

    <h1>Analytics Dashboard</h1>
    <p>Total links: {{ $links->count() }}</p>

    <table>
        <thead>
        <tr>
            <th>Short URL</th>
            <th>Original URL</th>
            <th>Total Clicks</th>
            <th>Browsers</th>
            <th>Top Referrers</th>
            <th>Status</th>
            <th>Created</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($links as $link)
            <tr>
                <td>
                    <a href="{{ $link->short_url }}" target="_blank">
                        {{ $link->short_url }}
                    </a>
                </td>
                <td>
                    <a href="{{ $link->original_url }}" target="_blank">
                        {{ Str::limit($link->original_url, 50) }}
                    </a>
                </td>
                <td>
                    <span class="total">{{ $link->clicks_count }}</span>
                </td>
                <td>
                    @forelse ($link->browser_stats as $browser => $count)
                        <span class="badge">{{ $browser ?: 'Unknown' }}: {{ $count }}</span>
                    @empty
                        <span class="inactive">No data</span>
                    @endforelse
                </td>
                <td>
                    @forelse ($link->top_referrers as $referrer => $count)
                        <div>
                            <a href="{{ $referrer }}" target="_blank">
                                {{ Str::limit($referrer, 40) }}
                            </a>
                            <span class="badge">{{ $count }}</span>
                        </div>
                    @empty
                        <span class="inactive">No referrers</span>
                    @endforelse
                </td>
                <td>
                    @if ($link->is_active)
                        <span class="green">Active</span>
                    @else
                        <span class="inactive">Inactive</span>
                    @endif
                </td>
                <td>{{ $link->created_at->diffForHumans() }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No links found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

@endsection
