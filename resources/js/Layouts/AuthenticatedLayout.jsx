import ApplicationLogo from "@/Components/ApplicationLogo";
import Dropdown from "@/Components/Dropdown";
import NavLink from "@/Components/NavLink";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink";
import { Link, usePage } from "@inertiajs/react";
import { useState, useEffect } from "react";
import Footer from "@/Components/Footer";

export default function AuthenticatedLayout({ header, children }) {
    const { auth } = usePage().props;
    const user = auth?.user || {};

    const [showingNavigationDropdown, setShowingNavigationDropdown] =
        useState(false);
    useEffect(() => {
        const root = document.documentElement;

        const theme = {
            background: user?.page_bkg_clr || null,
            background2: user?.card_bkg_clr || null,
            background3: user?.hdr_bkg_clr || null,
            background4: user?.footer_bkg_clr || null,
            text1: user?.text_clr || null,
            text2: user?.hdr_text_clr || null,
            text3: user?.footer_text_clr || null,
        };

        const setVar = (name, value) => {
            if (value) root.style.setProperty(name, value);
        };

        setVar("--background", theme.background);
        setVar("--background-2", theme.background2);
        setVar("--background-3", theme.background3);
        setVar("--background-4", theme.background4);
        setVar("--text-1", theme.text1);
        setVar("--text-2", theme.text2);
        setVar("--text-3", theme.text3);
    }, [user]);
    return (
        <div className="h-screen bg-background overflow-visible flex flex-col justify-between">
            <nav className="border-b border-gray-100 bg-background-2">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="flex h-16 justify-between">
                        <div className="flex">
                            <div className="flex shrink-0 items-center">
                                <Link href="/">
                                    <ApplicationLogo className="border border-text-1 rounded-full block h-12 w-auto fill-current text-text-1" />
                                </Link>
                            </div>

                            <div className="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <NavLink
                                    href={route("dashboard.index")}
                                    active={route().current("dashboard.index")}
                                >
                                    Dashboard
                                </NavLink>
                                 <NavLink
                                    href={route("home")}
                                    active={route().current("home")}
                                >
                                    Home
                                </NavLink>
                                 <NavLink
                                    href={route("patients.index")}
                                    // active={route().current("patients.index")}
                                >
                                    Patients
                                </NavLink>
                                  <NavLink
                                    href={route("visits.index")}
                                    active={route().current("visits.index")}
                                >
                                    Visits
                                </NavLink>
                            </div>
                        </div>

                        <div className="hidden sm:ms-6 sm:flex sm:items-center">
                            <div className="relative ms-3">
                                <Dropdown>
                                    <Dropdown.Trigger>
                                        <span className="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                className="inline-flex items-center rounded-md border border-transparent bg-background-3 px-3 py-2 text-sm font-medium leading-4 text-text-2 transition duration-150 ease-in-out hover:text-text-3 focus:outline-none"
                                            >
                                                {user.name}

                                                <svg
                                                    className="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fillRule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clipRule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </Dropdown.Trigger>

                                    <Dropdown.Content className="flex flex-col w-fit bg-background-2 rounded-md shadow-md">
                                        <a
                                            className="block w-full px-4 py-2 text-start text-text-1 hover:bg-background-3 hover:text-text-2 transition-colors duration-150"
                                            href={route("users.show", user.id)}
                                        >
                                            Profile
                                        </a>
                                        {user.role === "user" ? (
                                            <a
                                                className="block w-full px-4 py-2 text-start text-text-1 hover:bg-background-3 hover:text-text-2 transition-colors duration-150"
                                                href={route(
                                                    "subscriptions.show",
                                                    user.id,
                                                )}
                                            >
                                                My Subscription
                                            </a>
                                        ) : (
                                            <a
                                                className="block w-full px-4 py-2 text-start text-text-1 hover:bg-background-3 hover:text-text-2 transition-colors duration-150"
                                                href={route(
                                                    "subscriptions.index",
                                                )}
                                            >
                                              Subscriptions
                                            </a>
                                        )}

                                        <Dropdown.Link
                                            className="block w-full px-4 py-2 text-start text-text-1 hover:bg-background-3 hover:text-text-2 transition-colors duration-150"
                                            href={route("logout")}
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </Dropdown.Link>
                                    </Dropdown.Content>
                                </Dropdown>
                            </div>
                        </div>

                        <div className="-me-2 flex items-center sm:hidden">
                            <button
                                onClick={() =>
                                    setShowingNavigationDropdown(
                                        (previousState) => !previousState,
                                    )
                                }
                                className="inline-flex items-center justify-center rounded-md p-2 text-text-2 transition duration-150 ease-in-out hover:bg-background-3 hover:text-text-3 focus:bg-background-3 focus:text-text-3 focus:outline-none"
                            >
                                <svg
                                    className="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        className={
                                            !showingNavigationDropdown
                                                ? "inline-flex"
                                                : "hidden"
                                        }
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        className={
                                            showingNavigationDropdown
                                                ? "inline-flex"
                                                : "hidden"
                                        }
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    className={
                        (showingNavigationDropdown ? "block" : "hidden") +
                        " sm:hidden"
                    }
                >
                    <div className="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            href={route("dashboard.index")}
                            active={route().current("dashboard.index")}
                        >
                            Dashboard
                        </ResponsiveNavLink>
                    </div>

                    <div className="border-t border-gray-200 pb-1 pt-4">
                        <div className="px-4">
                            <div className="text-base font-medium text-gray-800">
                                {user.name}
                            </div>
                            <div className="text-sm font-medium text-gray-500">
                                {user.email}
                            </div>
                        </div>

                        <div className="mt-3 space-y-1">
                            <ResponsiveNavLink
                                href={route("users.show", user.id)}
                            >
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                href={route("users.show", user.id)}
                            >
                                My Subscription
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                method="post"
                                href={route("logout")}
                                as="button"
                            >
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            {header && (
                <header className="bg-background-3 shadow">
                    <div className="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {header}
                    </div>
                </header>
            )}
            <main className="overflow-auto">{children}</main>

            <Footer />
        </div>
    );
}
