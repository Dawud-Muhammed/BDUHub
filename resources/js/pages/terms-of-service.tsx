import { Link } from "@inertiajs/react";
import { useBranding } from "@/lib/branding";

export default function TermsOfService() {
    const { appName, organizationName, supportEmail } = useBranding();

    return (
        <main className="mx-auto max-w-3xl space-y-6 px-6 py-12">
            <h1 className="text-3xl font-bold">Terms of Service</h1>
            <p>{appName} provides access to academic and administrative services at {organizationName}.</p>
            <h2 className="text-xl font-semibold">Using your account</h2>
            <p>Keep your credentials private. Access and update records only when authorized for your role.</p>
            <h2 className="text-xl font-semibold">University policies</h2>
            <p>Contact the university administration for the approved terms governing access to university systems.</p>
            {supportEmail && <a href={`mailto:${supportEmail}`} className="block underline">{supportEmail}</a>}
            <nav className="flex gap-6"><Link href="/login" className="underline">Back to login</Link><Link href="/privacy-policy" className="underline">Privacy Policy</Link></nav>
        </main>
    );
}
