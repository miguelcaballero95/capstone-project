import { ProfileForm } from '@/components/profile/profile-form';
import { update } from '@/routes/profile';

export default function EditProfilePage() {
    return <ProfileForm action={update.form()} />;
}
