<div class="mt-8 border-t pt-8">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Workflow History</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">Timeline of all workflow transitions</p>
    </div>

    @if($auditLogs->isEmpty())
        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
            <p class="text-sm text-gray-600 dark:text-gray-400">No workflow transitions yet. This article is still in draft state.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach($auditLogs as $log)
                <div class="flex gap-4">
                    <!-- Timeline dot and line -->
                    <div class="flex flex-col items-center">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                            <svg class="h-5 w-5 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        @if(!$loop->last)
                            <div class="mt-2 w-1 flex-1 bg-gray-300 dark:bg-gray-600"></div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 pb-6">
                        <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-900">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900 dark:text-white">
                                        <span class="inline-block px-2 py-1 text-sm font-semibold rounded-full" style="
                                            @if($log->to_status === 'submitted')
                                                background-color: #dbeafe; color: #1e40af;
                                            @elseif($log->to_status === 'under_review')
                                                background-color: #fed7aa; color: #92400e;
                                            @elseif($log->to_status === 'revision_requested')
                                                background-color: #fecaca; color: #991b1b;
                                            @elseif($log->to_status === 'revised')
                                                background-color: #dbeafe; color: #1e40af;
                                            @elseif($log->to_status === 'approved_by_editor')
                                                background-color: #dcfce7; color: #166534;
                                            @elseif($log->to_status === 'final_review')
                                                background-color: #f3e8ff; color: #6b21a8;
                                            @elseif($log->to_status === 'published')
                                                background-color: #dcfce7; color: #166534;
                                            @elseif($log->to_status === 'archived')
                                                background-color: #e5e7eb; color: #374151;
                                            @endif
                                        ">
                                            {{ ucfirst(str_replace('_', ' ', $log->to_status)) }}
                                        </span>
                                    </p>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                        by <span class="font-medium text-gray-900 dark:text-white">{{ $log->actor?->name ?? 'Unknown User' }}</span>
                                    </p>
                                    @if($log->reason)
                                        <div class="mt-2 rounded bg-white p-2 dark:bg-gray-800">
                                            <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Feedback:</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $log->reason }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4 flex-shrink-0 text-right">
                                    <p class="text-xs text-gray-500 dark:text-gray-500">
                                        {{ $log->created_at->format('M d, Y') }}<br>
                                        <span class="text-xs font-medium">{{ $log->created_at->format('H:i') }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
