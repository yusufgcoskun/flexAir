<div id="alertContainer" class="fixed top-5 right-5 z-60 hidden flex max-w-sm flex-col gap-3 px-2">
</div>

<div id="confirmContainer" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 px-4 py-6">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 text-center shadow-2xl">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-2xl text-red-600">⚠</div>
        <h3 id="confirmTitle" class="text-xl font-semibold text-gray-900">Confirm</h3>
        <p id="confirmMessage" class="mt-3 text-sm text-gray-500">Are you sure you want to perform this action?</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <button id="confirmCancel" onclick="hideConfirm(false)" class="rounded-md border border-gray-200 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100">Cancel</button>
            <button id="confirmOk" onclick="hideConfirm(true)" class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">Yes</button>
        </div>
    </div>
</div>
