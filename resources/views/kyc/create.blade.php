<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            KYC Verification
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg">
                <div class="p-6">

                    @if(session('success'))
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('kyc.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                Aadhaar Number
                            </label>

                            <input
                                type="text"
                                name="aadhaar_number"
                                class="w-full border rounded p-2"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                PAN Number
                            </label>

                            <input
                                type="text"
                                name="pan_number"
                                class="w-full border rounded p-2"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded"
                        >
                            Submit KYC
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
