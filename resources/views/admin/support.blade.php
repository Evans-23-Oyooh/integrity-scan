@extends('layouts.admin')

@section('content')
<div style="padding: 30px;">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="font-size: 32px; font-weight: 700; color: #333; margin-bottom: 8px;">
            <i class="fas fa-headset"></i> Support Messages
        </h1>
        <p style="color: #666;">Manage user support inquiries</p>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; border: 2px solid #10b981; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px;">
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Open</div>
            <div style="font-size: 28px; font-weight: 700; color: #3b82f6;">{{ $stats['open'] ?? 0 }}</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">In Progress</div>
            <div style="font-size: 28px; font-weight: 700; color: #f59e0b;">{{ $stats['in_progress'] ?? 0 }}</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Resolved</div>
            <div style="font-size: 28px; font-weight: 700; color: #10b981;">{{ $stats['resolved'] ?? 0 }}</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; margin-bottom: 8px;">Total</div>
            <div style="font-size: 28px; font-weight: 700; color: #6b7280;">{{ $stats['total'] ?? 0 }}</div>
        </div>
    </div>

    <!-- Messages Table -->
    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <tr>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Subject</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">From</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Status</th>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Date</th>
                        <th style="padding: 16px; text-align: center; font-weight: 600; color: #333; font-size: 13px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                    <tr style="border-top: 1px solid #f0f0f0; hover: background: #f9fafb;">
                        <td style="padding: 16px; font-size: 14px; color: #333; font-weight: 500;">{{ $message->subject }}</td>
                        <td style="padding: 16px; font-size: 13px; color: #666;">
                            {{ $message->name }}<br>
                            <span style="color: #999;">{{ $message->email }}</span>
                        </td>
                        <td style="padding: 16px;">
                            <span style="display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;
                                @if($message->status === 'open') background: #dbeafe; color: #1d4ed8;
                                @elseif($message->status === 'in_progress') background: #fef3c7; color: #92400e;
                                @elseif($message->status === 'resolved') background: #d1fae5; color: #065f46;
                                @else background: #e5e7eb; color: #374151;
                                @endif
                            ">
                                {{ ucfirst(str_replace('_', ' ', $message->status)) }}
                            </span>
                        </td>
                        <td style="padding: 16px; font-size: 13px; color: #666;">{{ $message->created_at->format('M d, Y') }}</td>
                        <td style="padding: 16px; text-align: center;">
                            <a href="{{ route('admin.support.show', $message->id) }}" 
                               style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 12px; font-weight: 600;">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #999;">
                            <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 12px; display: block;"></i>
                            No support messages found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($messages->hasPages())
    <div style="margin-top: 24px; display: flex; justify-content: center; gap: 8px;">
        {{ $messages->links() }}
    </div>
    @endif
</div>
@endsection
