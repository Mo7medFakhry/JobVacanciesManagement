@php
    if (auth()->user()->role == 'admin') {
        $formAction = route('companies.update', ['company' => $company->id, 'redirectToList' => request('redirectToList')]);
    } elseif (auth()->user()->role == 'companyOwner') {
        $formAction = route('myCompany.update');
    }

@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Company') . ' - ' . $company->name }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form method="POST" action="{{ $formAction }}">
                @csrf
                @method('PUT')

                <!-- Company Details -->
                <div class="mb-4 bg-gray-100 p-4 rounded-lg border border-gray-400 shadow-sm">
                    <h3 class="text-lg font-semibold">Company Details</h3>
                    <p>Enter The Company Details</p>

                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-bold mb-2">Company Name</label>
                        <input type="text" name="name" id="name"
                            class="w-full px-3 py-2 border rounded-lg @error('name') border-red-500 @enderror"
                            value="{{ old('name', $company->name) }}">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="address" class="block text-gray-700 font-bold mb-2">Address</label>
                        <input type="text" name="address" id="address"
                            class="w-full px-3 py-2 border rounded-lg @error('address') border-red-500 @enderror"
                            value="{{ old('address', $company->address) }}">
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="industry" class="block text-gray-700 font-bold mb-2">Industry</label>
                        <select name="industry" id="industry" value="{{ old('industry', $company->industry) }}"
                            class="w-full px-3 py-2 border rounded-lg">
                            @foreach ($industries as $industry)
                                <option value="{{ $industry }}">{{ $industry }}</option>
                            @endforeach
                        </select>
                        @error('industry')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="website" class="block text-gray-700 font-bold mb-2">Website(optional)</label>
                        <input type="text" name="website" id="website"
                            class="w-full px-3 py-2 border rounded-lg @error('website') border-red-500 @enderror"
                            value="{{ old('website', $company->website) }}">
                        @error('website')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <!-- Company Owner -->
                <div class="mb-4 bg-gray-100 p-4 rounded-lg border border-gray-400 shadow-sm">
                    <h3 class="text-lg font-semibold">Company Owner</h3>
                    <p>Enter The Company Owner </p>

                    <div class="mb-4">
                        <label for="owner_name" class="block text-gray-700 font-bold mb-2">Owner Name</label>
                        <input type="text" name="owner_name" id="owner_name"
                            class="w-full px-3 py-2 border rounded-lg @error('owner_name') border-red-500 @enderror"
                            value="{{ old('owner_name', $company->owner->name) }}">
                        @error('owner_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="owner_email" class="block text-gray-700 font-bold mb-2">Owner Email</label>
                        <input disabled type="text" name="owner_email" id="owner_email"
                            class="w-full px-3 py-2 border rounded-lg bg-gray-100  @error('owner_email') border-red-500 @enderror "
                            value="{{ old('owner_email', $company->owner->email) }}">
                        @error('owner_email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Owner Password (Can update the password) -->
                    <div class="mb-4">
                        <label for="owner_password" class="block text-gray-700 font-bold mb-2">Owner Change
                            Password</label>
                        <div class="relative" x-data="{ showPassword: false }">
                            <x-text-input id="owner_password" class="block mt-1 w-full" name="owner_password"
                                value="{{ old($company->owner->password) }}" autocomplete="current-password"
                                x-bind:type="showPassword ? 'text' : 'password'" />
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-2 flex items-center text-gray-500">
                                <!-- Eye Closed -->
                                <svg x-show="!showPassword" class="w-5 h-5" width="800px" height="800px"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2.99902 3L20.999 21M9.8433 9.91364C9.32066 10.4536 8.99902 11.1892 8.99902 12C8.99902 13.6569 10.3422 15 11.999 15C12.8215 15 13.5667 14.669 14.1086 14.133M6.49902 6.64715C4.59972 7.90034 3.15305 9.78394 2.45703 12C3.73128 16.0571 7.52159 19 11.9992 19C13.9881 19 15.8414 18.4194 17.3988 17.4184M10.999 5.04939C11.328 5.01673 11.6617 5 11.9992 5C16.4769 5 20.2672 7.94291 21.5414 12C21.2607 12.894 20.8577 13.7338 20.3522 14.5"
                                        stroke="#000000" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                                <!-- Eye open -->
                                <svg x-show="showPassword" class="w-5 h-5" width="800px" height="800px"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M15.0007 12C15.0007 13.6569 13.6576 15 12.0007 15C10.3439 15 9.00073 13.6569 9.00073 12C9.00073 10.3431 10.3439 9 12.0007 9C13.6576 9 15.0007 10.3431 15.0007 12Z"
                                        stroke="#000000" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M12.0012 5C7.52354 5 3.73326 7.94288 2.45898 12C3.73324 16.0571 7.52354 19 12.0012 19C16.4788 19 20.2691 16.0571 21.5434 12C20.2691 7.94291 16.4788 5 12.0012 5Z"
                                        stroke="#000000" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('owner_password')" class="mt-2" />
                    </div>
                </div>
                <div class="flex justify-end space-x-4">
                    <!-- Cancel and back to home index -->
                    @if(auth()->user()->role == 'companyOwner')
                        <a href="{{ route('myCompany.show') }}"
                            class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                            Cancel
                        </a>
                    @endif
                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('companies.index') }}"
                            class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                            Cancel
                        </a>
                    @endif

                    <button type="submit"
                        class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Update Company
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
