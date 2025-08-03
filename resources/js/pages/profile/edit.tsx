import { AppShell } from '@/components/app-shell';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, useForm, router } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Profil', href: '/profile/edit' },
];

interface KaderProfile {
    id?: number;
    nama: string;
    komisariat_id: number;
    jurusan: string;
    pt: string;
    golongan_darah?: string;
    no_whatsapp?: string;
    alamat_malang?: string;
    photo_path?: string;
}

interface Komisariat {
    id: number;
    name: string;
    code: string;
}

interface Props {
    profile: KaderProfile | null;
    komisariats: Komisariat[];
    bloodTypes: string[];
    [key: string]: unknown;
}

export default function EditProfile() {
    const { profile, komisariats, bloodTypes } = usePage<SharedData & Props>().props;
    
    const { data, setData, post, patch, processing, errors } = useForm({
        nama: profile?.nama || '',
        komisariat_id: profile?.komisariat_id || (komisariats[0]?.id || 1),
        jurusan: profile?.jurusan || 'Hukum',
        pt: profile?.pt || 'Universitas Brawijaya',
        golongan_darah: profile?.golongan_darah || '',
        no_whatsapp: profile?.no_whatsapp || '',
        alamat_malang: profile?.alamat_malang || '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (profile?.id) {
            patch(route('profile.update'), {
                preserveScroll: true,
                onSuccess: () => {
                    // Success message will be handled by the backend
                }
            });
        } else {
            post(route('profile.update'), {
                preserveScroll: true,
            });
        }
    };

    const handlePhotoUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0];
        if (file) {
            const formData = new FormData();
            formData.append('photo', file);
            
            router.post(route('profile.upload-photo'), formData, {
                preserveScroll: true,
                forceFormData: true,
            });
        }
    };

    return (
        <AppShell breadcrumbs={breadcrumbs}>
            <Head title="Edit Profil" />
            
            <div className="max-w-4xl mx-auto space-y-6">
                {/* Header */}
                <div className="bg-white dark:bg-gray-800 rounded-lg border p-6">
                    <h1 className="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        Edit Profil Kader
                    </h1>
                    <p className="text-gray-600 dark:text-gray-400">
                        Lengkapi profil Anda untuk mengakses semua fitur sistem.
                    </p>
                </div>

                {/* Profile Photo */}
                <div className="bg-white dark:bg-gray-800 rounded-lg border p-6">
                    <h2 className="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        Foto Profil
                    </h2>
                    <div className="flex items-center space-x-6">
                        <div className="flex-shrink-0">
                            {profile?.photo_path ? (
                                <img
                                    src={`/storage/${profile.photo_path}`}
                                    alt="Foto Profil"
                                    className="h-24 w-24 rounded-full object-cover border-4 border-[#065B2C]"
                                />
                            ) : (
                                <div className="h-24 w-24 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <svg className="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                            )}
                        </div>
                        <div className="flex-1">
                            <label htmlFor="photo" className="block">
                                <Button type="button" variant="outline" className="cursor-pointer">
                                    <input
                                        type="file"
                                        id="photo"
                                        name="photo"
                                        accept="image/*"
                                        onChange={handlePhotoUpload}
                                        className="sr-only"
                                    />
                                    Upload Foto
                                </Button>
                            </label>
                            <p className="mt-2 text-sm text-gray-500">
                                JPG, PNG maksimal 2MB
                            </p>
                        </div>
                    </div>
                </div>

                {/* Profile Form */}
                <form onSubmit={handleSubmit} className="bg-white dark:bg-gray-800 rounded-lg border p-6">
                    <h2 className="text-lg font-semibold text-gray-900 dark:text-white mb-6">
                        Informasi Pribadi
                    </h2>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {/* Nama */}
                        <div>
                            <Label htmlFor="nama">Nama Lengkap *</Label>
                            <Input
                                id="nama"
                                type="text"
                                value={data.nama}
                                onChange={(e) => setData('nama', e.target.value)}
                                className="mt-1"
                                required
                            />
                            {errors.nama && (
                                <p className="mt-1 text-sm text-red-600">{errors.nama}</p>
                            )}
                        </div>

                        {/* Komisariat */}
                        <div>
                            <Label htmlFor="komisariat_id">Komisariat *</Label>
                            <select
                                id="komisariat_id"
                                value={data.komisariat_id}
                                onChange={(e) => setData('komisariat_id', parseInt(e.target.value))}
                                className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#065B2C] focus:ring-[#065B2C] dark:border-gray-600 dark:bg-gray-700"
                                required
                            >
                                {komisariats.map((komisariat) => (
                                    <option key={komisariat.id} value={komisariat.id}>
                                        {komisariat.name}
                                    </option>
                                ))}
                            </select>
                            {errors.komisariat_id && (
                                <p className="mt-1 text-sm text-red-600">{errors.komisariat_id}</p>
                            )}
                        </div>

                        {/* Jurusan */}
                        <div>
                            <Label htmlFor="jurusan">Jurusan *</Label>
                            <Input
                                id="jurusan"
                                type="text"
                                value={data.jurusan}
                                onChange={(e) => setData('jurusan', e.target.value)}
                                className="mt-1"
                                required
                            />
                            {errors.jurusan && (
                                <p className="mt-1 text-sm text-red-600">{errors.jurusan}</p>
                            )}
                        </div>

                        {/* Perguruan Tinggi */}
                        <div>
                            <Label htmlFor="pt">Perguruan Tinggi *</Label>
                            <Input
                                id="pt"
                                type="text"
                                value={data.pt}
                                onChange={(e) => setData('pt', e.target.value)}
                                className="mt-1"
                                required
                            />
                            {errors.pt && (
                                <p className="mt-1 text-sm text-red-600">{errors.pt}</p>
                            )}
                        </div>

                        {/* Golongan Darah */}
                        <div>
                            <Label htmlFor="golongan_darah">Golongan Darah</Label>
                            <select
                                id="golongan_darah"
                                value={data.golongan_darah}
                                onChange={(e) => setData('golongan_darah', e.target.value)}
                                className="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-[#065B2C] focus:ring-[#065B2C] dark:border-gray-600 dark:bg-gray-700"
                            >
                                <option value="">Pilih Golongan Darah</option>
                                {bloodTypes.map((type) => (
                                    <option key={type} value={type}>
                                        {type}
                                    </option>
                                ))}
                            </select>
                            {errors.golongan_darah && (
                                <p className="mt-1 text-sm text-red-600">{errors.golongan_darah}</p>
                            )}
                        </div>

                        {/* WhatsApp */}
                        <div>
                            <Label htmlFor="no_whatsapp">Nomor WhatsApp</Label>
                            <Input
                                id="no_whatsapp"
                                type="text"
                                value={data.no_whatsapp}
                                onChange={(e) => setData('no_whatsapp', e.target.value)}
                                className="mt-1"
                                placeholder="08123456789"
                            />
                            {errors.no_whatsapp && (
                                <p className="mt-1 text-sm text-red-600">{errors.no_whatsapp}</p>
                            )}
                        </div>
                    </div>

                    {/* Alamat */}
                    <div className="mt-6">
                        <Label htmlFor="alamat_malang">Alamat di Malang</Label>
                        <Textarea
                            id="alamat_malang"
                            value={data.alamat_malang}
                            onChange={(e) => setData('alamat_malang', e.target.value)}
                            className="mt-1"
                            rows={3}
                            placeholder="Masukkan alamat lengkap di Malang"
                        />
                        {errors.alamat_malang && (
                            <p className="mt-1 text-sm text-red-600">{errors.alamat_malang}</p>
                        )}
                    </div>

                    {/* Submit Button */}
                    <div className="mt-8 flex justify-end">
                        <Button
                            type="submit"
                            disabled={processing}
                            className="bg-[#065B2C] hover:bg-[#054a24]"
                        >
                            {processing ? 'Menyimpan...' : 'Simpan Profil'}
                        </Button>
                    </div>
                </form>
            </div>
        </AppShell>
    );
}