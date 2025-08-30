<div class="p-6">
    <!-- Patient Header -->
    <div class="flex flex-col items-start justify-between gap-4 p-4 mb-6 bg-white rounded shadow md:flex-row md:items-center">
        <div class="flex items-center gap-4">
            <div class="relative w-1/2 sm:w-auto">
                <img class="object-cover w-16 h-16 border-2 border-white rounded-full shadow"
                    src="{{asset('storage/'.$patient->profile) }}"
                    alt="{{ $patient->first_name }}">

            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $patient->first_name }} {{ $patient->last_name }}</h1>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <span>ID: {{ $patient->id }}</span>
                    <span>•</span>
                    <span>{{ $patient->age ? $patient->age.' years old' : 'Age not specified' }}</span>
                    @if($patient->material_status)
                    <span>•</span>
                    <span>{{ ucfirst($patient->material_status) }}</span>
                    @endif
                    <span>•</span>
                    <span class="px-2 py-1 font-bold rounded-full ">
                        {{ ucfirst($patient->sex) }}
                    </span>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('patients.edit', $patient) }}"
                class="flex items-center gap-2 px-4 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="" viewBox="0 0 16 16">
                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                </svg> Edit Profile
            </a>
            <a href="{{ route('patients.index') }}"
                class="flex items-center gap-2 px-4 py-2 text-gray-800 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                </svg>Back
            </a>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="flex space-x-2 overflow-x-auto">
            @foreach([
            'personal' => 'Personal Information',
            'medical' => 'Medical Information',
            'documents' => 'Documents (' . $patient->documents->count() . ')',
            'appointments' => 'Appointments (' . $patient->documents->flatMap->appointments->count() . ')',
            'prescriptions' => 'Prescriptions (' . $patient->documents->flatMap->prescription->count() . ')',
            'payments' => 'Payments (' . $patient->documents->flatMap->payments->count() . ')'
            ] as $tab => $label)
            <button
                wire:click="changeTab('{{ $tab }}')"
                wire:loading.attr="disabled"
                @class([ 'whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm' , 'border-blue-500 text-blue-600'=> $activeTab === $tab,
                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' => $activeTab !== $tab
                ])
                >
                {{ $label }}
                <span wire:loading wire:target="changeTab('{{ $tab }}')">
                    <x-icon name="loader" class="inline w-4 h-4 ml-1 animate-spin" />
                </span>
            </button>
            @endforeach
        </nav>
    </div>


    <!-- Tab Content -->
    <div>
        @if($activeTab === 'personal')
        <!-- Personal Information Content -->
        <div class="p-8 pt-3 space-y-8 bg-white shadow-xl rounded-2xl">
            <!-- Header -->
            <div class="py-3 text-center border-b">
                <h2 class="text-2xl font-bold text-gray-900">Patient Profile</h2>
            </div>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 gap-8 mt-4 md:grid-cols-2 xl:grid-cols-3">
                <!-- Basic Info -->
                <div class="space-y-4 ">
                    <h3 class="pb-2 text-lg font-semibold text-gray-800 border-b">Basic Information</h3>
                    <div class="items-start justify-between w-full space-y-3 divide-">


                        <div class="flex items-start justify-between border-b ">
                            <label class="text-sm font-semibold text-blue-400">Full Name: </label>
                            <p class="mx-2 text-base font-medium text-gray-900">{{ $patient->first_name }} {{ $patient->last_name }}</p>
                        </div>

                        <div class="flex items-start justify-between border-b gap-x-2">
                            <label class="text-sm font-semibold text-blue-400">Gender:</label>
                            <p class="text-base font-medium text-gray-900">{{ ucfirst($patient->sex) }}</p>
                        </div>
                        <div class="flex items-start justify-between border-b gap-x-2">
                            <label class="text-sm font-semibold text-blue-400">Age:</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->age ?? 'Not specified' }}</p>
                        </div>

                        <div class="flex items-start justify-between border-b ">
                            <label class="text-sm font-semibold text-blue-400">Marital Status:</label>
                            <p class="text-base font-medium text-gray-900">{{ ucfirst($patient->material_status ?? 'Not specified') }}</p>
                        </div>
                        @if($patient->material_status === 'married' && $patient->sex === 'female')
                        <div class="flex items-start justify-between border-b">
                            <label class="text-sm font-semibold text-blue-400">Husband's Name</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->husband_name ?? 'Not specified' }}</p>
                        </div>
                        @endif
                        @if($patient->nid)
                        <div class="flex items-start justify-between border-b gap-x-2">
                            <label class="text-sm font-semibold text-blue-400">National ID: </label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->nid }}</p>
                        </div>
                        @endif
                        <div class="flex items-start justify-between border-b gap-x-2">
                            <label class="text-sm font-semibold text-blue-400">Father's Name: </label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->father_name ?? 'Not specified' }}</p>
                        </div>
                        @if($patient->interducer)
                        <div class="flex items-start justify-between border-b gap-x-2">
                            <label class="text-sm font-semibold text-blue-400">Introducer: </label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->interducer }}</p>
                        </div>
                        @endif

                    </div>
                </div>

                <!-- Contact Info -->
                <div class="space-y-4">
                    <h3 class="pb-2 text-lg font-semibold text-gray-800 border-b">Contact Information</h3>
                    <div class="space-y-3">
                        <div class="flex items-start justify-between border-b">
                            <label class="text-sm text-green-500">Phone Number</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->phone_number }}</p>
                        </div>
                        @if($patient->secondary_phone_number)
                        <div class="flex items-start justify-between border-b">
                            <label class="text-sm text-green-500">Secondary Phone</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->secondary_phone_number }}</p>
                        </div>
                        @endif
                        @if($patient->email)
                        <div class="flex items-start justify-between border-b">
                            <label class="text-sm text-green-500">Email</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->email }}</p>
                        </div>
                        @endif
                        <div class="flex items-start justify-between border-b">
                            <label class="text-sm text-green-500">Address</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->address }}</p>
                        </div>
                        @if($patient->secondary_address)
                        <div class="flex items-start justify-between border-b">
                            <label class="text-sm text-green-500">Secondary Address</label>
                            <p class="text-base font-medium text-gray-900">{{ $patient->secondary_address }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="space-y-4">
                    <h3 class="pb-2 text-lg font-semibold text-gray-800 border-b">Profile Photo</h3>
                    <div class="flex flex-col items-center justify-center text-center md:col-span-2 lg:col-span-1">
                        <div class="p-4 overflow-hidden border border-gray-200 shadow-lg rounded-xl bg-gray-50">
                            <img class="object-cover w-48 h-48 rounded-lg"
                                src="{{asset('storage/'.$patient->profile) }}"
                                alt="{{ $patient->first_name }} {{ $patient->last_name }}">
                        </div>
                    </div>
                </div>


            </div>
        </div>

        @elseif($activeTab === 'medical')
        <!-- Medical Information Content -->
        <div>
            @if(!$editingMedicalInfo)
            @if($patient->medicalInfo)
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Medical Information</h3>
                    <button wire:click="editMedicalInfo"
                        class="flex items-center gap-1 px-3 py-1 text-sm text-white bg-blue-600 rounded hover:bg-blue-700">
                        <x-icon name="edit" class="w-4 h-4" /> Edit
                    </button>
                </div>
                <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
                    <!-- Basic Medical Info -->
                    <div class="w-1/2">
                        <h4 class="mb-4 font-medium text-gray-900 text-md">Vital Statistics</h4>
                        <div class="space-y-3">
                            <div class="flex items-start justify-between border-b">
                                <label class="block text-sm font-medium text-blue-400">Height</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $patient->medicalInfo->height ? $patient->medicalInfo->height.' cm' : 'Not specified' }}</p>
                            </div>
                            <div class="flex items-start justify-between border-b">
                                <label class="block text-sm font-medium text-blue-400">Weight</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $patient->medicalInfo->weight ? $patient->medicalInfo->weight.' kg' : 'Not specified' }}</p>
                            </div>

                            <div class="flex items-start justify-between border-b">
                                <label class="block text-sm font-medium text-blue-400">Blood Type</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $patient->medicalInfo->blood_type ?? 'Not specified' }}
                                </p>
                            </div>
                            @if($patient->medicalInfo->allergies)
                            <div class="flex items-start justify-between border-b">
                                <label class="block text-sm font-medium text-blue-400">Allergies</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $patient->medicalInfo->allergies }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Medical History -->
                    <div class="px-5">
                        <h3 class="mb-4 text-lg font-medium text-gray-900">Medical History</h3>
                        <div class="space-y-3 ">

                            @if($patient->medicalInfo->chronic_diseases)
                            <div class="flex items-start justify-between border-b gap-x-2">
                                <label class="block text-sm font-medium text-blue-400 whitespace-nowrap">Chronic Diseases:</label>
                                <p class="text-sm text-gray-900">{{ $patient->medicalInfo->chronic_diseases }} </p>
                            </div>
                            @endif
                            @if($patient->medicalInfo->medications)
                            <div class="flex items-start justify-between border-b gap-x-2">
                                <label class="block text-sm font-medium text-blue-400">Current Medications:</label>
                                <p class="text-sm text-gray-900">{{ $patient->medicalInfo->medications }}</p>
                            </div>
                            @endif
                            @if($patient->medicalInfo->surgeries)
                            <div class="flex items-start justify-between border-b gap-x-2">
                                <label class="block text-sm font-medium text-blue-400">Previous Surgeries:</label>
                                <p class="text-sm text-gray-900">{{ $patient->medicalInfo->surgeries }}</p>
                            </div>
                            @endif
                            @if($patient->medicalInfo->family_history)
                            <div class="flex items-start justify-between border-b gap-x-2">
                                <label class="block text-sm font-medium text-blue-400">Family History:</label>
                                <p class="text-sm text-gray-900">{{ $patient->medicalInfo->family_history }}</p>
                            </div>
                            @endif

                            <div class="flex items-start justify-between border-b gap-x-2">
                                <label class="block text-sm font-medium text-blue-400">description:</label>
                                <p class="text-sm text-gray-900">{{ $patient->medicalInfo->description }}</p>
                            </div>



                            <div class="flex items-start justify-between border-b gap-x-2">
                                <label class="block text-sm font-medium text-blue-400">File:</label>
                                <a href="{{ asset('storage/' . $patient->medicalInfo->fileuploads) }}" class="mt-2
                                     text-blue-600 hover:underline" target="_blank">View File</a>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- Add Medical Info Button -->
            <div class="p-6 overflow-hidden text-center bg-white rounded-lg shadow">
                <div class="mb-4 text-blue-400">
                    <x-icon name="alert-circle" class="w-12 h-12 mx-auto" />
                </div>
                <h3 class="mb-2 text-lg font-medium text-gray-900">No Medical Information Found</h3>
                <p class="mb-4 text-gray-600">This patient doesn't have any medical information recorded yet.</p>
                <button wire:click="editMedicalInfo"
                    class="inline-flex items-center gap-2 px-4 py-2 text-white transition bg-blue-600 rounded-lg hover:bg-blue-700">
                    <x-icon name="plus" class="w-5 h-5" /> Add Medical Information
                </button>
            </div>
            @endif
            @else
            <!-- Medical Info Form -->
            <div class="overflow-hidden bg-white rounded-lg shadow">
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ $patient->medicalInfo ? 'Edit' : 'Add' }} Medical Information
                    </h3>
                </div>

                <form wire:submit.prevent="saveMedicalInfo" class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
                    <!-- Height -->
                    <div class="flex items-center gap-x-1">
                        <label for="height" class="block w-32 mb-1 text-sm font-medium text-gray-700">Height (cm)</label>
                        <input type="number" step="0.1" id="height" wire:model="medicalInfoForm.height"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <!-- Weight -->
                    <div class="flex items-center gap-x-1">
                        <label for="weight" class="block w-32 mb-1 text-sm font-medium text-gray-700">Weight (kg)</label>
                        <input type="number" step="0.1" id="weight" wire:model="medicalInfoForm.weight"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <!-- Blood Type -->
                    <div class="flex items-center gap-x-1">
                        <label for="blood_type" class="block w-32 mb-1 text-sm font-medium text-gray-700">Blood Type</label>
                        <select id="blood_type" wire:model="medicalInfoForm.blood_type"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                            <option value="">Select Blood Type</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                    </div>

                    <!-- Allergies -->
                    <div class="flex items-center gap-x-1">
                        <label for="allergies" class="block w-32 mb-1 text-sm font-medium text-gray-700">Allergies</label>
                        <textarea id="allergies" wire:model="medicalInfoForm.allergies" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <!-- Chronic Diseases -->
                    <div class="flex items-center gap-x-1">
                        <label for="chronic_diseases" class="block w-32 mb-1 text-sm font-medium text-gray-700">Chronic Diseases</label>
                        <textarea id="chronic_diseases" wire:model="medicalInfoForm.chronic_diseases" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <!-- Medications -->
                    <div class="flex items-center gap-x-1">
                        <label for="medications" class="block w-32 mb-1 text-sm font-medium text-gray-700">Current Medications</label>
                        <textarea id="medications" wire:model="medicalInfoForm.medications" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <!-- Surgeries -->
                    <div class="flex items-center gap-x-1">
                        <label for="surgeries" class="block w-32 mb-1 text-sm font-medium text-gray-700">Previous Surgeries</label>
                        <textarea id="surgeries" wire:model="medicalInfoForm.surgeries" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <!-- Family History -->
                    <div class="flex items-center gap-x-1">
                        <label for="family_history" class="block w-32 mb-1 text-sm font-medium text-gray-700">Family History</label>
                        <textarea id="family_history" wire:model="medicalInfoForm.family_history" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    <!-- Desc -->
                    <div class="flex items-center gap-x-1">
                        <label for="description" class="block w-32 mb-1 text-sm font-medium text-gray-700">More Diseses</label>
                        <textarea id="description" wire:model="medicalInfoForm.description" rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    <!-- File Uploads -->
                    <!-- File Upload -->
                    <div>
                        <label>Medical File</label>
                        <input type="file" wire:model="medicalInfoForm.fileuploads" class="w-full border rounded" />

                        <!-- Show old file if exists -->
                        @if($patient->medicalInfo && $patient->medicalInfo->fileuploads)
                        <p class="mt-2">
                            Current File:
                            <a href="{{ asset('storage/'.$patient->medicalInfo->fileuploads) }}" target="_blank" class="text-blue-600 underline">
                                View File
                            </a>
                        </p>
                        @endif

                        <!-- Livewire temporary preview -->
                        @if ($medicalInfoForm['fileuploads'] instanceof \Livewire\TemporaryUploadedFile)
                        <p class="mt-2 text-green-600">New file selected: {{ $medicalInfoForm['fileuploads']->getClientOriginalName() }}</p>
                        @endif
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end gap-3 pt-4 border-t md:col-span-2">
                        <button type="button" wire:click="cancelEditMedicalInfo"
                            class="px-4 py-2 text-gray-800 bg-gray-200 rounded-lg hover:bg-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            <x-icon name="save" class="w-5 h-5" />
                            {{ $patient->medicalInfo ? 'Update' : 'Save' }} Medical Info
                        </button>
                    </div>
                </form>
            </div>
            @endif
        </div>
        @elseif($activeTab === 'documents')
        @livewire('patient.documents.index', ['patient' => $patient], key('documents-'.$patient->id))

        @elseif($activeTab === 'appointments')
        @livewire('patient.appointments.index', ['patient' => $patient], key('appointments-'.$patient->id))
        @elseif($activeTab === 'payments')

        @livewire('patient.payments.index', ['patient' => $patient], key('payments-'.$patient->id))
        @elseif ($activeTab === 'prescriptions')
        @livewire('patient.prescription.index', ['patient' => $patient], key('prescriptions-'.$patient->id))
        @endif
    </div>

</div>