
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            MLM Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6">
                    <h3 class="text-lg font-bold">
                        Welcome, {{ Auth::user()->name }}
                    </h3>
                </div>
            </div>


<div class="bg-green-100 border border-green-300 rounded-lg p-4 mb-4">
    <h3 class="text-lg font-bold">Wallet Balance</h3>

    <p class="text-2xl font-bold text-green-700">
        ₹{{ Auth::user()->incomes()->sum('amount') }}
    </p>
</div>


<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

    <a href="{{ route('kyc.create') }}"
       class="bg-blue-500 text-white p-4 rounded text-center">
        KYC Verification
    </a>

    <a href="{{ route('bank.create') }}"
       class="bg-green-500 text-white p-4 rounded text-center">
        Bank Details
    </a>

    <a href="{{ route('income.index') }}"
       class="bg-purple-500 text-white p-4 rounded text-center">
        Income History
    </a>

</div>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="font-bold mb-2">My Profile</h4>

                        <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
                        <p><strong>Status:</strong> {{ Auth::user()->status }}</p>
                        <p><strong>Rank:</strong> {{ Auth::user()->rank }}</p>
                        <p><strong>KYC Status:</strong>{{ Auth::user()->kyc->status ?? 'Not Submitted' }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="font-bold mb-2">Referral Details</h4>

                        <p>
                            <strong>Referral Code:</strong>
                            {{ Auth::user()->referral_code }}
                        </p>

                        <p class="mt-2">
                            <strong>Referral Link:</strong>
                        </p>

                        <input
                            type="text"
                            class="w-full border rounded p-2 mt-1"
                            readonly
                            value="{{ url('/register?ref=' . Auth::user()->referral_code) }}"
                        >


                        <div class="mt-4"> <p> <strong>Direct Referrals:</strong> {{ $directReferrals }} </p> </div>
                        <div class="mt-2"><p><strong>Total Team:</strong> {{ $totalTeam }}</p></div>
                    
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-4">
    <div class="p-6">
        <h4 class="font-bold mb-3">My Referrals</h4>

        @if($referrals->count())

            <table class="w-full border">
                <thead>
                    <tr>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Email</th>
                        <th class="border p-2">Referral Code</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($referrals as $referral)
                        <tr>
                            <td class="border p-2">{{ $referral->name }}</td>
                            <td class="border p-2">{{ $referral->email }}</td>
                            <td class="border p-2">{{ $referral->referral_code }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <p>No referrals found.</p>

        @endif





        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-4">
    <div class="p-6">
        <h4 class="font-bold mb-3">My Team</h4>

        <table class="w-full border">
            <thead>
                <tr>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Referral Code</th>
                    <th class="border p-2">Joining Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($referrals as $member)
                    <tr>
                        <td class="border p-2">{{ $member->name }}</td>
                        <td class="border p-2">{{ $member->referral_code }}</td>
                        <td class="border p-2">{{ $member->joining_date }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="border p-2 text-center">
                            No Team Members Found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
    </div>
</div>


                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>

