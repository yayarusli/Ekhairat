@extends('layouts.app')

@section('content')

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
</head>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Create New Event</h1>
            <p class="text-gray-600 mt-2">Fill in the details below to create and publish your event</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left Side: Form -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Event Details</h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <!-- Event Title -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Event Title</label>
                            <input type="text" id="eventTitle" placeholder="Enter event title..."
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                   oninput="updatePreview()">
                        </div>

                        <!-- Event Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Event Description</label>
                            <textarea id="eventDetails" rows="4" placeholder="Write your event details here..."
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors resize-none"
                                      oninput="updatePreview()"></textarea>
                        </div>

                        <!-- Event Date & Time -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Event Date</label>
                                <input type="date" id="eventDate" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                       onchange="updatePreview()">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Event Time</label>
                                <input type="time" id="eventTime" 
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                       onchange="updatePreview()">
                            </div>
                        </div>

                        <!-- Event Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Event Location</label>
                            <input type="text" id="eventLocation" placeholder="Enter event location..."
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                   oninput="updatePreview()">
                        </div>

                        <!-- Event Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Event Category</label>
                            <select id="eventCategory" 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                    onchange="updatePreview()">
                                <option value="">Select a category</option>
                                <option value="religious">Religious</option>
                                <option value="community">Community</option>
                                <option value="educational">Educational</option>
                                <option value="social">Social</option>
                                <option value="charity">Charity</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Event Capacity -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Attendees</label>
                            <input type="number" id="eventCapacity" min="1" placeholder="Enter maximum number of attendees..."
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                                   oninput="updatePreview()">
                        </div>

                        <!-- Registration Required -->
                        <div class="flex items-center">
                            <input type="checkbox" id="registrationRequired" 
                                   class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded"
                                   onchange="updatePreview()">
                            <label for="registrationRequired" class="ml-2 block text-sm text-gray-700">
                                Registration required for this event
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Image Upload Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Event Image</h2>
                    </div>
                    <div class="p-6">
                        <div class="border-2 border-dashed border-blue-300 rounded-xl p-8 text-center cursor-pointer transition-colors hover:bg-blue-50"
                             id="dropArea" 
                             ondragover="handleDragOver(event)" 
                             ondrop="handleDrop(event)">
                            <input type="file" id="eventImage" class="hidden" accept="image/*" onchange="previewImage(event)">
                            <label for="eventImage" class="flex flex-col items-center justify-center cursor-pointer">
                                <svg class="w-16 h-16 text-blue-400 mb-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4a1 1 0 011-1h8a1 1 0 011 1v12M7 16l5-5 5 5M7 16h10"/>
                                </svg>
                                <p class="text-gray-600 mb-1">Drag & drop your image here</p>
                                <p class="text-gray-500 text-sm">or <span class="text-primary-600 font-medium">browse files</span></p>
                                <p class="text-gray-400 text-xs mt-2">Supports JPG, PNG, GIF (Max 5MB)</p>
                            </label>
                        </div>
                        <div id="imagePreview" class="mt-4 hidden">
                            <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                                <div class="flex items-center">
                                    <img id="previewThumbnail" class="h-10 w-10 object-cover rounded mr-3">
                                    <span id="fileName" class="text-gray-700"></span>
                                </div>
                                <button type="button" onclick="removeImage()" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button class="flex-1 bg-primary-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-primary-700 transition-colors shadow-md hover:shadow-lg flex items-center justify-center">
                        <i class="fas fa-paper-plane mr-2"></i> Publish Event
                    </button>
                    <button class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-lg font-medium hover:bg-gray-300 transition-colors flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i> Save Draft
                    </button>
                </div>
            </div>

            <!-- Right Side: Preview -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                    <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">Event Preview</h2>
                    </div>
                    <div class="p-6">
                        <div id="previewCard" class="space-y-4">
                            <div class="relative">
                                <img id="previewImage" src="https://via.placeholder.com/600x250.png?text=Event+Image" 
                                     alt="Event Preview" class="rounded-xl w-full h-48 object-cover">
                                <div id="previewCategory" class="absolute top-4 left-4 bg-primary-600 text-white text-xs font-medium px-3 py-1 rounded-full">
                                    Category
                                </div>
                                <div id="previewRegistration" class="absolute top-4 right-4 bg-green-500 text-white text-xs font-medium px-3 py-1 rounded-full hidden">
                                    Registration Required
                                </div>
                            </div>
                            
                            <div class="space-y-3">
                                <h3 id="previewTitle" class="text-2xl font-bold text-gray-800">Event Title Here</h3>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-calendar-alt text-primary-500 mr-2"></i>
                                    <span id="previewDate">Date not set</span>
                                </div>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-clock text-primary-500 mr-2"></i>
                                    <span id="previewTime">Time not set</span>
                                </div>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-map-marker-alt text-primary-500 mr-2"></i>
                                    <span id="previewLocation">Location not set</span>
                                </div>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-users text-primary-500 mr-2"></i>
                                    <span id="previewCapacity">Capacity not set</span>
                                </div>
                                
                                <p id="previewDetails" class="text-gray-600 leading-relaxed pt-2 border-t border-gray-100">
                                    Event description will appear here once you start typing...
                                </p>
                            </div>
                            
                            <div class="pt-4">
                                <button class="w-full bg-primary-600 text-white py-3 rounded-lg font-medium hover:bg-primary-700 transition-colors">
                                    Register Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Preview Help Text -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div>
                            <h3 class="font-medium text-blue-800">Preview Information</h3>
                            <p class="text-blue-700 text-sm mt-1">This preview shows how your event will appear to visitors. All changes are updated in real-time as you fill out the form.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Image handling functions
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                    document.getElementById('previewThumbnail').src = e.target.result;
                    document.getElementById('fileName').textContent = file.name;
                    document.getElementById('imagePreview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function removeImage() {
            document.getElementById('eventImage').value = '';
            document.getElementById('previewImage').src = 'https://via.placeholder.com/600x250.png?text=Event+Image';
            document.getElementById('imagePreview').classList.add('hidden');
        }

        // Drag and drop functionality
        function handleDragOver(event) {
            event.preventDefault();
            event.currentTarget.classList.add('bg-blue-100', 'border-blue-400');
        }

        function handleDrop(event) {
            event.preventDefault();
            event.currentTarget.classList.remove('bg-blue-100', 'border-blue-400');
            
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('eventImage').files = files;
                previewImage({ target: { files: files } });
            }
        }

        // Update preview based on form inputs
        function updatePreview() {
            // Update title
            const title = document.getElementById('eventTitle').value || "Event Title Here";
            document.getElementById('previewTitle').innerText = title;
            
            // Update description
            const details = document.getElementById('eventDetails').value || "Event description will appear here once you start typing...";
            document.getElementById('previewDetails').innerText = details;
            
            // Update date
            const dateInput = document.getElementById('eventDate').value;
            if (dateInput) {
                const date = new Date(dateInput);
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                document.getElementById('previewDate').innerText = date.toLocaleDateString('en-US', options);
            } else {
                document.getElementById('previewDate').innerText = "Date not set";
            }
            
            // Update time
            const timeInput = document.getElementById('eventTime').value;
            if (timeInput) {
                const [hours, minutes] = timeInput.split(':');
                const time = new Date();
                time.setHours(parseInt(hours), parseInt(minutes));
                document.getElementById('previewTime').innerText = time.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
            } else {
                document.getElementById('previewTime').innerText = "Time not set";
            }
            
            // Update location
            const location = document.getElementById('eventLocation').value || "Location not set";
            document.getElementById('previewLocation').innerText = location;
            
            // Update category
            const category = document.getElementById('eventCategory').value;
            const categoryElement = document.getElementById('previewCategory');
            if (category) {
                categoryElement.innerText = category.charAt(0).toUpperCase() + category.slice(1);
                categoryElement.classList.remove('hidden');
            } else {
                categoryElement.classList.add('hidden');
            }
            
            // Update capacity
            const capacity = document.getElementById('eventCapacity').value;
            if (capacity) {
                document.getElementById('previewCapacity').innerText = `${capacity} attendees maximum`;
            } else {
                document.getElementById('previewCapacity').innerText = "Capacity not set";
            }
            
            // Update registration required
            const registrationRequired = document.getElementById('registrationRequired').checked;
            const registrationElement = document.getElementById('previewRegistration');
            if (registrationRequired) {
                registrationElement.classList.remove('hidden');
            } else {
                registrationElement.classList.add('hidden');
            }
        }

        // Initialize with current date as default
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            document.getElementById('eventDate').value = formattedDate;
            updatePreview();
        });
    </script>

@endsection
