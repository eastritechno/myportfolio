@extends('layouts.app')

@section('title', 'Profile - MyPortfolio')

@section('content')
<section class="relative h-40 md:h-48 flex flex-col justify-center items-center text-center overflow-hidden py-6">
    <div class="absolute inset-0 bg-gradient-to-r from-amber-500 via-pink-500 
    to-indigo-500 animate-gradient-x opacity-80"></div>
</section>


<div class="container mx-auto px-6 py-10 max-w-4xl">
    {{-- Kartu Utama --}}
    <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-100">

        {{-- FOTO PROFIL --}}
        {{-- FOTO PROFIL --}}
<div class="flex flex-col md:flex-row items-center md:items-start gap-6 mb-10">
    <div class="flex flex-col items-center">
        {{-- Gambar profil --}}
        <img
            src="{{ Auth::user()->profile_photo_url ?? 'https://randomuser.me/api/portraits/men/75.jpg' }}"
            alt="Foto Profil"
            class="w-32 h-32 rounded-full object-cover border-4 border-amber-400 shadow mb-3">

        {{-- Tombol Upload & Delete --}}
        <div class="flex gap-3">
            {{-- Upload --}}
            <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="photo"
    class="bg-amber-500 text-white text-sm px-4 py-2 rounded-lg cursor-pointer hover:bg-amber-600 transition flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
        viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15.232 5.232l3.536 3.536M4 13.5V21h7.5l9-9a2.121 2.121 0 00-3-3l-9 9z" />
    </svg>
    Change Photo
</label>

                <input type="file" name="photo" id="photo" class="hidden" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <div>
        <h2 class="text-xl font-semibold text-gray-800">{{ Auth::user()->name }}</h2>
        <p class="text-gray-600">{{ Auth::user()->email }}</p>
        <p class="text-sm text-gray-500 mt-1">Update biodata dan informasi profesional Anda di bawah ini.</p>
    </div>
</div>


        {{-- FORM PROFIL --}}
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- BIODATA --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">🧍‍♂️ Biodata</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Tempat Lahir</label>
                        <input type="text" name="birth_place" value="{{ old('birth_place', Auth::user()->birth_place ?? '') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', Auth::user()->birth_date ?? '') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone ?? '') }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Kewarganegaraan</label>
                        <select name="nationality"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            <option value="">-- Pilih Negara --</option>
                            @php
                            $countries = [
                            "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Argentina", "Armenia", "Australia", "Austria",
                            "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin",
                            "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso",
                            "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile",
                            "China", "Colombia", "Comoros", "Congo (Brazzaville)", "Congo (Kinshasa)", "Costa Rica", "Croatia", "Cuba",
                            "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt",
                            "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia", "Fiji", "Finland",
                            "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea",
                            "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq",
                            "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kuwait",
                            "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania",
                            "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands",
                            "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro",
                            "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand",
                            "Nicaragua", "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman", "Pakistan", "Palau",
                            "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal",
                            "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia",
                            "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia",
                            "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands",
                            "Somalia", "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "Sudan", "Suriname",
                            "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Timor-Leste", "Togo",
                            "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine",
                            "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Vatican City",
                            "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
                            ];
                            @endphp

                            @foreach ($countries as $country)
                            <option value="{{ $country }}" {{ old('nationality', Auth::user()->nationality ?? '') == $country ? 'selected' : '' }}>
                                {{ $country }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-1">Alamat</label>
                        <textarea name="address" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">{{ old('address', Auth::user()->address ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- PENDIDIKAN --}}
            <div x-data="educationForm()" class="mt-10">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">🎓 Pendidikan</h3>

                {{-- Daftar Pendidikan --}}
                <template x-for="(edu, index) in educations" :key="index">
                    <div class="border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50 relative">
                        <button type="button"
                            @click="removeEducation(index)"
                            class="absolute top-2 right-2 text-red-500 hover:text-red-600"
                            title="Hapus pendidikan ini">
                            ✕
                        </button>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Jenjang Pendidikan</label>
                                <input type="text" :name="'educations[' + index + '][level]'"
                                    x-model="edu.level"
                                    placeholder="Contoh: S1, SMA, D3, dll"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Institusi / Universitas</label>
                                <input type="text" :name="'educations[' + index + '][institution]'"
                                    x-model="edu.institution"
                                    placeholder="Nama institusi pendidikan"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Bidang Studi</label>
                                <input type="text" :name="'educations[' + index + '][major]'"
                                    x-model="edu.major"
                                    placeholder="Contoh: Teknik Informatika, Akuntansi, dll"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Tahun Lulus</label>
                                <input type="text" :name="'educations[' + index + '][year]'"
                                    x-model="edu.year"
                                    placeholder="Contoh: 2022"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Tombol Tambah Pendidikan --}}
                <div class="flex justify-end">
                    <button type="button"
                        @click="addEducation"
                        x-show="educations.length < 10"
                        class="flex items-center gap-2 bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pendidikan
                    </button>
                </div>
            </div>
            {{-- PENGALAMAN --}}
            <div x-data="experienceForm()" class="mt-10">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">💼 Pengalaman Kerja</h3>
                {{-- Tombol Tambah --}}
                <div class="flex justify-end mb-4">
                    <button type="button"
                        @click="addExperience"
                        x-show="experiences.length < 10"
                        class="flex items-center gap-2 bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pengalaman
                    </button>
                </div>
                {{-- Daftar Pengalaman --}}
                <template x-for="(exp, index) in experiences" :key="index">
                    <div class="border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50 relative">
                        <button type="button"
                            @click="removeExperience(index)"
                            class="absolute top-2 right-2 text-red-500 hover:text-red-600"
                            title="Hapus pengalaman ini">✕</button>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Posisi / Jabatan</label>
                                <input type="text" :name="'experiences['+index+'][position]'"
                                    x-model="exp.position"
                                    placeholder="Contoh: Software Engineer"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Perusahaan</label>
                                <input type="text" :name="'experiences['+index+'][company]'"
                                    x-model="exp.company"
                                    placeholder="Nama perusahaan"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Periode</label>
                                <input type="text" :name="'experiences['+index+'][period]'"
                                    x-model="exp.period"
                                    placeholder="Contoh: 2020 - 2023"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Deskripsi Pekerjaan / Proyek</label>
                                <textarea :name="'experiences['+index+'][description]'"
                                    x-model="exp.description"
                                    rows="2"
                                    placeholder="Ceritakan pekerjaan, proyek, atau tanggung jawab utama..."
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none"></textarea>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            {{-- SKILL --}}
            <div x-data="skillSelect()" class="mt-10 mb-10">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">🧠 Skill / Keahlian</h3>

                {{-- Daftar skill --}}
                <div class="flex flex-wrap gap-3 mb-4">
                    <template x-for="(skill, index) in skills" :key="index">
                        <div class="flex items-center bg-gray-100 border rounded-full px-3 py-1">
                            <span x-text="skill" class="text-sm text-gray-800"></span>&nbsp;
                            <button type="button"
                                @click="removeSkill(index)"
                                class="bg-black rounded-full w-5 h-5 flex items-center justify-center ml-2 hover:bg-gray-800 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            <input type="hidden" :name="'skills[' + index + ']'" :value="skill">
                        </div>
                    </template>
                </div>

                {{-- Input cari skill + tombol tambah (1 baris) --}}
                <div class="flex items-center gap-3 relative mb-4">
                    {{-- Input pencarian --}}
                    <div class="flex-1 relative">
                        <input type="text"
                            x-model="search"
                            @input="filterSkills"
                            @keydown.enter.prevent="addSkill"
                            placeholder="Ketik untuk mencari skill (misal: React, Leadership, Python...)"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-amber-400 focus:outline-none">

                        {{-- Dropdown hasil pencarian --}}
                        <div x-show="filteredSkills.length > 0 && search.length > 0"
                            class="absolute z-20 bg-white border border-gray-300 mt-1 rounded-lg shadow-lg w-full max-h-60 overflow-y-auto">
                            <template x-for="skill in filteredSkills" :key="skill">
                                <div @click="selectSkill(skill)"
                                    class="px-4 py-2 hover:bg-amber-100 cursor-pointer text-gray-700 text-sm">
                                    <span x-text="skill"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Tombol tambah skill --}}
                    <button type="button"
                        @click="addSkill"
                        x-show="search.trim().length > 0 && skills.length < 20"
                        class="flex items-center gap-2 bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah
                    </button>
                </div>
                <p class="text-gray-500 text-sm mt-2 max-skill-notif">
                    Maksimal 20 skill dapat ditambahkan.
                </p>

            </div>
            {{-- TOMBOL SIMPAN --}}
            <div class="pt-6">
                <button type="submit"
                    class="bg-amber-500 text-white px-8 py-3 rounded-lg hover:bg-amber-600 transition font-medium">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
<script>
    function educationForm() {
        return {
            educations: [],

            addEducation() {
                if (this.educations.length < 10) {
                    this.educations.push({
                        level: '',
                        institution: '',
                        major: '',
                        year: ''
                    });
                }
            },

            removeEducation(index) {
                this.educations.splice(index, 1);
            },
        }
    }

    function experienceForm() {
        return {
            experiences: [],

            addExperience() {
                if (this.experiences.length < 10) {
                    this.experiences.push({
                        position: '',
                        company: '',
                        period: '',
                        description: ''
                    });
                }
            },

            removeExperience(index) {
                this.experiences.splice(index, 1);
            },
        }
    }

    function skillForm() {
        return {
            skills: [],
            addSkill() {
                if (this.skills.length < 20) this.skills.push('');
            },
            removeSkill(index) {
                this.skills.splice(index, 1);
            },
        }
    }
</script>
{{-- ===================================================== --}}
{{-- SCRIPT UNTUK FORM PROFILE --}}
{{-- ===================================================== --}}
@php
$userSkills = old('skills');
if (!$userSkills) {
$userSkills = isset(Auth::user()->skills)
? (is_array(Auth::user()->skills) ? Auth::user()->skills : explode(',', Auth::user()->skills))
: [];
}
@endphp

<script>
    // @formatter:off
    // ========== PENDIDIKAN ==========
    function educationForm() {
        return {
            educations: [],
            addEducation() {
                if (this.educations.length < 10) {
                    this.educations.push({
                        level: '',
                        institution: '',
                        major: '',
                        year: ''
                    });
                }
            },
            removeEducation(index) {
                this.educations.splice(index, 1);
            },
        }
    }

    // ========== PENGALAMAN ==========
    function experienceForm() {
        return {
            experiences: [],
            addExperience() {
                if (this.experiences.length < 10) {
                    this.experiences.push({
                        position: '',
                        company: '',
                        period: '',
                        description: ''
                    });
                }
            },
            removeExperience(index) {
                this.experiences.splice(index, 1);
            },
        }
    }

    // ========== SKILL ==========
    function skillSelect() {
        return {
            search: '',
            skills: JSON.parse('{!! json_encode($userSkills) !!}'),
            allSkills: [
                'JavaScript', 'Python', 'Java', 'PHP', 'C#', 'C++', 'TypeScript', 'HTML', 'CSS', 'React.js', 'Vue.js', 'Angular',
                'Node.js', 'Laravel', 'Django', 'Flutter', 'Swift', 'Kotlin', 'SQL', 'AWS', 'Docker', 'Kubernetes', 'Git', 'Linux',
                'UI/UX Design', 'Figma', 'Adobe Photoshop', 'Adobe Illustrator', 'Adobe XD', '3D Modeling', 'Motion Graphics',
                'Project Management', 'Agile', 'Scrum', 'Product Management', 'Business Analysis', 'Strategic Planning',
                'Leadership', 'Communication', 'Problem Solving', 'Teamwork', 'Critical Thinking', 'Time Management',
                'Creativity', 'Adaptability', 'Decision Making',
                'Data Analysis', 'Machine Learning', 'Deep Learning', 'Data Visualization', 'Power BI', 'Tableau', 'Excel',
                'Digital Marketing', 'SEO', 'SEM', 'Copywriting', 'Social Media Management', 'Email Marketing', 'Google Ads',
                'Customer Service', 'Public Speaking', 'Negotiation', 'Research', 'Quality Assurance', 'Technical Writing'
            ],
            filteredSkills: [],

            // fungsi bantu untuk update warna notif
            updateNotifColor() {
                const notif = document.querySelector('.max-skill-notif');
                if (notif) {
                    notif.style.color = this.skills.length >= 20 ? 'red' : '#6b7280'; // merah / abu-abu Tailwind
                }
            },

            filterSkills() {
                const term = this.search.toLowerCase();
                this.filteredSkills = this.allSkills
                    .filter(s => s.toLowerCase().includes(term))
                    .slice(0, 10);
            },

            selectSkill(skill) {
                if (!this.skills.includes(skill) && this.skills.length < 20) {
                    this.skills.push(skill);
                }
                this.search = '';
                this.filteredSkills = [];
                this.updateNotifColor();
            },

            addSkill() {
                if (this.search.trim() && !this.skills.includes(this.search) && this.skills.length < 20) {
                    this.skills.push(this.search.trim());
                    this.search = '';
                    this.filteredSkills = [];
                }
                this.updateNotifColor();
            },

            removeSkill(index) {
                this.skills.splice(index, 1);
                this.updateNotifColor();
            },
        }
    }

    // @formatter:on
</script>