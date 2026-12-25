import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import { Transition } from "@headlessui/react";
import { Link, useForm, usePage } from "@inertiajs/react";

export default function UpdateProfileInformation({
    mustVerifyEmail,
    status,
    className = "",
}) {
    const user = usePage().props.auth.user;

    const { data, setData, patch, errors, processing, recentlySuccessful } =
        useForm({
            name: user.name || "",
            email: user.email || "",
            mobile: user.mobile || null,
            tel: user.tel || null,
            prof_tittle: user.prof_tittle || null,
            clinic_name: user.clinic_name || null,
            clinic_address: user.clinic_address || null,
            clinic_contact: user.clinic_contact || null,
            whatsapp: user.whatsapp || null,
            clinic_slogan: user.clinic_slogan || null,
            clinic_logo_path: null,
            page_bkg_clr: user.page_bkg_clr || null,
            text_clr: user.text_clr || null,
            card_bkg_clr: user.card_bkg_clr || null,
            hdr_bkg_clr: user.hdr_bkg_clr || null,
            hdr_text_clr: user.hdr_text_clr || null,
            footer_bkg_clr: user.footer_bkg_clr || null,
            footer_text_clr: user.footer_text_clr || null,
        });

    const submit = (e) => {
        e.preventDefault();
        console.log("Submitting data:", {
            ...data,
            clinic_logo_path: data.clinic_logo_path ? data.clinic_logo_path : null,
        });
         if (data.clinic_logo_path && data.clinic_logo_path instanceof File) {
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (data.clinic_logo_path.size > maxSize) {
            alert('File size must be less than 2MB');
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!allowedTypes.includes(data.clinic_logo_path.type)) {
            alert('Only JPG, PNG, and GIF files are allowed');
            return;
        }
    }
        patch(route("profile.update"), {
            preserveScroll: true,
            // You might want to add onSuccess and onError callbacks
            onSuccess: () => {
                // Clear the file input after successful upload if needed
                const fileInput = document.getElementById("clinic_logo_path");
                if (fileInput) fileInput.value = "";
            },
            onError: (errors) => {
                console.log("Upload errors:", errors);
            },
        });
    };

    return (
        <section className={className}>
            <header>
                <h2 className="text-lg font-medium text-gray-900">
                    Profile Information
                </h2>

                <p className="mt-1 text-sm text-gray-600">
                    Update your account's profile information and email address.
                </p>
            </header>

            <form onSubmit={submit} className="mt-6 space-y-6">
                {Object.keys(errors).length > 0 && (
                    <div className="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul className="list-disc pl-5">
                            {Object.values(errors).map((error, index) => (
                                <li key={index}>{error}</li>
                            ))}
                        </ul>
                    </div>
                )}
                <div>
                    <InputLabel htmlFor="name" value="Name" />

                    <TextInput
                        id="name"
                        className="mt-1 block w-full"
                        value={data.name}
                        onChange={(e) => setData("name", e.target.value)}
                        required
                        isFocused
                        autoComplete="name"
                    />

                    <InputError className="mt-2" message={errors.name} />
                </div>

                <div>
                    <InputLabel htmlFor="email" value="Email" />

                    <TextInput
                        id="email"
                        type="email"
                        className="mt-1 block w-full"
                        value={data.email}
                        onChange={(e) => setData("email", e.target.value)}
                        required
                        autoComplete="username"
                    />

                    <InputError className="mt-2" message={errors.email} />
                </div>

                {mustVerifyEmail && user.email_verified_at === null && (
                    <div>
                        <p className="mt-2 text-sm text-gray-800">
                            Your email address is unverified.
                            <Link
                                href={route("verification.send")}
                                method="post"
                                as="button"
                                className="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                            >
                                Click here to re-send the verification email.
                            </Link>
                        </p>

                        {status === "verification-link-sent" && (
                            <div className="mt-2 text-sm font-medium text-green-600">
                                A new verification link has been sent to your
                                email address.
                            </div>
                        )}
                    </div>
                )}
                {/* Mobile */}
                <div>
                    <InputLabel htmlFor="mobile" value="Mobile" />
                    <input
                        type="number"
                        id="mobile"
                        className="mt-1 block w-full"
                        value={data.mobile}
                        onChange={(e) => setData("mobile", e.target.value)}
                    />
                    <InputError className="mt-2" message={errors.mobile} />
                </div>

                {/* Tel */}
                <div>
                    <InputLabel htmlFor="tel" value="Telephone" />
                    <input
                        type="number"
                        id="tel"
                        className="mt-1 block w-full"
                        value={data.tel}
                        onChange={(e) => setData("tel", e.target.value)}
                    />
                    <InputError className="mt-2" message={errors.tel} />
                </div>

                {/* Professional Title */}
                <div>
                    <InputLabel
                        htmlFor="prof_tittle"
                        value="Professional Title"
                    />
                    <TextInput
                        id="prof_tittle"
                        className="mt-1 block w-full"
                        value={data.prof_tittle}
                        onChange={(e) => setData("prof_tittle", e.target.value)}
                    />
                    <InputError className="mt-2" message={errors.prof_tittle} />
                </div>

                {/* Clinic Name */}
                <div>
                    <InputLabel htmlFor="clinic_name" value="Clinic Name" />
                    <TextInput
                        id="clinic_name"
                        className="mt-1 block w-full"
                        value={data.clinic_name}
                        onChange={(e) => setData("clinic_name", e.target.value)}
                    />
                    <InputError className="mt-2" message={errors.clinic_name} />
                </div>

                {/* Clinic Address */}
                <div>
                    <InputLabel
                        htmlFor="clinic_address"
                        value="Clinic Address"
                    />
                    <TextInput
                        id="clinic_address"
                        className="mt-1 block w-full"
                        value={data.clinic_address}
                        onChange={(e) =>
                            setData("clinic_address", e.target.value)
                        }
                    />
                    <InputError
                        className="mt-2"
                        message={errors.clinic_address}
                    />
                </div>

                {/* Clinic Contact */}
                <div>
                    <InputLabel
                        htmlFor="clinic_contact"
                        value="Clinic Contact"
                    />
                    <input
                        type="number"
                        id="clinic_contact"
                        className="mt-1 block w-full"
                        value={data.clinic_contact}
                        onChange={(e) =>
                            setData("clinic_contact", e.target.value)
                        }
                    />
                    <InputError
                        className="mt-2"
                        message={errors.clinic_contact}
                    />
                </div>

                {/* WhatsApp */}
                <div>
                    <InputLabel htmlFor="whatsapp" value="WhatsApp" />
                    <input
                        type="number"
                        id="whatsapp"
                        className="mt-1 block w-full"
                        value={data.whatsapp}
                        onChange={(e) => setData("whatsapp", e.target.value)}
                    />
                    <InputError className="mt-2" message={errors.whatsapp} />
                </div>

                {/* Clinic Slogan */}
                <div>
                    <InputLabel htmlFor="clinic_slogan" value="Clinic Slogan" />
                    <TextInput
                        id="clinic_slogan"
                        className="mt-1 block w-full"
                        value={data.clinic_slogan}
                        onChange={(e) =>
                            setData("clinic_slogan", e.target.value)
                        }
                    />
                    <InputError
                        className="mt-2"
                        message={errors.clinic_slogan}
                    />
                </div>

                {/* Clinic Logo Path */}
                <div>
                    <InputLabel
                        htmlFor="clinic_logo_path"
                        value="Clinic Logo"
                    />
                      {/* Show existing logo if present */}
    {user.clinic_logo_path && (
        <img
            src={`/storage/${user.clinic_logo_path}`}
            alt="Clinic Logo"
            className="mb-2 h-20 w-20 object-cover"
        />
    )}
                    <input
                        type="file"
                        id="clinic_logo_path"
                        name="clinic_logo_path"
                        accept="image/*"
                        className="mt-1 block w-full"
                        onChange={(e) => {
                            if (e.target.files && e.target.files[0]) {
                                setData("clinic_logo_path", e.target.files[0]);
                            } else {
                                setData("clinic_logo_path", null);
                            }
                        }}
                    />
                    <InputError
                        className="mt-2"
                        message={errors.clinic_logo_path}
                    />
                </div>

                {/* Color Pickers */}
                <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    {[
                        { id: "page_bkg_clr", label: "Page Background Color" },
                        { id: "text_clr", label: "Text Color" },
                        { id: "card_bkg_clr", label: "Card Background Color" },
                        { id: "hdr_bkg_clr", label: "Header Background Color" },
                        { id: "hdr_text_clr", label: "Header Text Color" },
                        {
                            id: "footer_bkg_clr",
                            label: "Footer Background Color",
                        },
                        { id: "footer_text_clr", label: "Footer Text Color" },
                    ].map((field) => (
                        <div
                            key={field.id}
                            className="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40"
                        >
                            <InputLabel
                                htmlFor={field.id}
                                value={field.label}
                            />
                            <input
                                type="color"
                                id={field.id}
                                name={field.id}
                                value={data[field.id]}
                                className="mt-2 w-16 h-10 cursor-pointer"
                                onChange={(e) =>
                                    setData(field.id, e.target.value)
                                }
                            />
                            <InputError
                                message={errors[field.id]}
                                className="mt-2"
                            />
                        </div>
                    ))}
                </div>
                <div className="flex items-center gap-4">
                    <PrimaryButton disabled={processing}>Save</PrimaryButton>

                    <Transition
                        show={recentlySuccessful}
                        enter="transition ease-in-out"
                        enterFrom="opacity-0"
                        leave="transition ease-in-out"
                        leaveTo="opacity-0"
                    >
                        <p className="text-sm text-gray-600">Saved.</p>
                    </Transition>
                </div>
            </form>
        </section>
    );
}
