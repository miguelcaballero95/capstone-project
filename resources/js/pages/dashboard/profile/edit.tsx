import { ProfileForm } from '@/components/profile/profile-form';
import { update } from '@/routes/dashboard/profile';

export default function DashboardEditProfilePage() {
    return <ProfileForm action={update.form()} />;
}
