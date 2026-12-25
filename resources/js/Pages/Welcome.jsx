import { Head, Link } from "@inertiajs/react";
import ApplicationLogo from "@/Components/ApplicationLogo";
import Footer from "@/Components/Footer";

export default function Welcome({ auth, laravelVersion, phpVersion }) {
    const handleImageError = () => {
        document
            .getElementById("screenshot-container")
            ?.classList.add("!hidden");
        document.getElementById("docs-card")?.classList.add("!row-span-1");
        document
            .getElementById("docs-card-content")
            ?.classList.add("!flex-row");
        document.getElementById("background")?.classList.add("!hidden");
    };

    return (
        <>
            <Head title="Welcome" />
            {/* <div className=" bg-background text-text-1 h-screen overflow-auto"> */}
            {/* <img
                    id="background"
                    className="absolute -left-20 top-0 max-w-[877px] object-cover"
                    src="https://laravel.com/assets/img/welcome/background.svg"
                /> */}

            <div
                className="min-h-screen w-screen flex flex-col bg-cover bg-no-repeat bg-center bg-background selection:bg-background selection:text-text-1"
                style={{
                    backgroundImage:
                        "url('https://laravel.com/assets/img/welcome/background.svg')",
                }}
            >
                {/* Header */}
                <header className="sticky top-0 flex items-center justify-between w-full p-2">
                    <div className="flex lg:col-start-2 lg:justify-center ">
                        <ApplicationLogo className="border border-text-1 rounded-full block h-24 w-auto fill-current text-text-2" />
                    </div>
                    <nav className="flex gap-2 ">
                        {auth.user ? (
                            <Link
                                href={route("dashboard")}
                                className="rounded-md px-3 py-2 text-text-1 ring-1 ring-transparent transition hover:text-text-1/70 focus:outline-none focus-visible:ring-text-2"
                            >
                                Dashboard
                            </Link>
                        ) : (
                            <>
                                <Link
                                    href={route("login")}
                                    className="rounded-md px-3 py-2 text-text-2 border border-text-1 bg-background2 ring-1 ring-transparent transition hover:text-text-1/70 focus:outline-none focus-visible:ring-text-2"
                                >
                                    Log in
                                </Link>
                                <Link
                                    href={route("register")}
                                    className="rounded-md px-3 py-2 text-text-1 border border-text-1 bg-background2 ring-1 ring-transparent transition hover:text-text-1/70 focus:outline-none focus-visible:ring-text-2"
                                >
                                    Register
                                </Link>
                            </>
                        )}
                    </nav>
                </header>

                {/* Main content fills middle */}
                <main className="flex-grow mt-6 p-2">
                  <div className="grid gap-6 lg:grid-cols-2 lg:gap-8">
                        <a
                            href=""
                            id="docs-card"
                            className="flex flex-col text-card-foreground items-start gap-6 rounded-lg bg-card-background p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-card-foreground/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] md:row-span-3 lg:p-10 lg:pb-10  dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                        >
                            <img src="" alt="" />
                            <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16"></div>
                            <h2 className="text-xl font-semibold text-text-1">
                                Vibrant Ecosystem
                            </h2>
                            aaaaaaaaaa
                        </a>

                        <a
                            href=""
                            className="flex items-start gap-4 text-card-foreground rounded-lg bg-card-background p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-card-foreground/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                        >
                            <img src="" alt="" />
                            <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16"></div>
                            <h2 className="text-xl font-semibold text-text-1">
                                Vibrant Ecosystem
                            </h2>
                            bbbbbbbb
                        </a>

                        <a
                            href=""
                            className="flex items-start text-card-foreground gap-4 rounded-lg bg-card-background p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-card-foreground/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#FF2D20] lg:pb-10 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#FF2D20]"
                        >
                            <img src="" alt="" />
                            <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16"></div>
                            <h2 className="text-xl font-semibold text-text-1">
                                Vibrant Ecosystem
                            </h2>
                            cccccccc
                        </a>

                        <div className=" flex items-start text-card-foreground gap-4 rounded-lg bg-card-background p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] lg:pb-10 dark:ring-zinc-800">
                            <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#FF2D20]/10 sm:size-16"></div>

                            <div className="pt-3 sm:pt-5">
                                <h2 className="text-xl font-semibold text-text-1">
                                    Vibrant Ecosystem
                                </h2>

                                <p className="mt-4 text-sm/relaxed">dddddddd</p>
                            </div>
                        </div>
                    </div>
                </main>

                {/* Footer pinned at bottom */}
                <Footer />
            </div>

            {/* </div> */}
        </>
    );
}
