@php
    // [nama, inisial, peran utama, peran tambahan]
    $crew = [
        ['Rizal Carwani', 'RC', 'Project Lead', ['Backend & API Developer', 'UI/UX Designer']],
        ['Mochamad Roby Aliansyah', 'R', 'Frontend Web Developer', ['3D Modeler']],
        ['Ghani Hibatul Wafi', 'G', 'AR Developer', ['Unity Developer']],
        ['Sofiyah Nazifa Mayhendrison', 'S', 'Mobile Developer', ['Mobile UI Designer']],
        ['Syadza Maulila Najwa', 'S', 'Illustrator & Game Artist', ['Documentation & Reporting']],
        ['Salwa Putri Amilia', 'S', 'Illustrator & Game Artist', ['Documentation & Reporting']],
    ];
@endphp
<section id="awak" class="band dark-band">
    <p class="eyebrow text-brass">Awak Kapal</p>
    <h2 class="title">Para Awak di Balik Spice Tides</h2>
    <p class="lead">Enam awak dari S1 Terapan Teknologi Rekayasa Multimedia, Telkom University, yang membawa pinisi ini berlayar dari sketsa di atas kertas sampai ke meja main, web, dan aplikasi AR.</p>

    <ul class="mx-auto mt-10 grid max-w-5xl gap-4 text-left sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($crew as [$name, $initials, $role, $skills])
            <li class="flex items-center gap-4 rounded-xl border border-brass bg-sand p-5 text-ocean-700 transition duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-ocean-700 text-xl text-brass" aria-hidden="true">{{ $initials }}</span>
                <div>
                    <h3 class="text-xl font-bold">{{ $name }}</h3>
                    <p class="text-sm uppercase text-terra">{{ $role }}</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($skills as $skill)
                            <span class="rounded-full border border-brass px-3 py-0.5 text-sm">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</section>
