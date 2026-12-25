import ApplicationLogo from "@/Components/ApplicationLogo";
import { Link } from "@inertiajs/react";
import Footer from "@/Components/Footer";

export default function GuestLayout({ children }) {
    return (
        <div className="flex flex-col bg-sky-200 min-h-screen ">
            <div className="pt-6 flex justify-center">
                <Link href="/">
                    <ApplicationLogo className="border border-text-1 rounded-full h-20 w-20 fill-current text-text-1" />
                </Link>
            </div>
            <div className="flex-grow max-w-screen-sm mx-auto w-full px-6 sm:px-0">
                <div className="my-6 bg-orange-300 px-6 py-4 shadow-md sm:max-w-screen-xl sm:mx-auto sm:rounded-lg">
                    {children}
                </div>
            </div>

            <Footer />
        </div>
    );
}
