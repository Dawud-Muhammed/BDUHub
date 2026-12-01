import { Link } from "@inertiajs/react";
import { useBranding } from "@/lib/branding";

export default function PrivacyPolicy() {
    const { appName, organizationName, supportEmail } = useBranding();

    return (
        <main className="mx-auto max-w-3xl space-y-6 px-6 py-12">
            <h1 className="text-3xl font-bold">Privacy Policy</h1>
            <p>{appName} supports enrollment, course administration, and student services at {organizationName}.</p>
            <h2 className="text-xl font-semibold">Information in the portal</h2>
            <p>Depending on your role and the services you use, records can include contact details, course registrations, grades, and payment information.</p>
            <h2 className="text-xl font-semibold">Questions about your records</h2>
            <p>Contact the university administration to request the approved privacy policy, ask about access or retention, or request a correction.</p>
            {supportEmail && <a href={`mailto:${supportEmail}`} className="block underline">{supportEmail}</a>}
            <nav className="flex gap-6"><Link href="/login" className="underline">Back to login</Link><Link href="/terms-of-service" className="underline">Terms of Service</Link></nav>
        </main>
    );
}
