import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, Link, useForm } from "@inertiajs/react";

export default function Register() {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: "",
        email: "",
        password: "",
        password_confirmation: "",
        mobile: "",
        tel: "",
        prof_tittle: "",
        clinic_name: "",
        clinic_address: "",
        clinic_contact: "",
        whatsapp: "",
        clinic_slogan: "",
        clinic_logo_path: "",
        page_bkg_clr: "",
        text_clr: "",
        card_bkg_clr: "",
        hdr_bkg_clr: "",
        hdr_text_clr: "",
        footer_bkg_clr: "",
        footer_text_clr: "",
    });

    const submit = (e) => {
        e.preventDefault();

        post(route("register"), {
            onFinish: () => reset("password", "password_confirmation"),
        });
    };

    return (
        <GuestLayout>
            {/* <Head title="Register" />

            <form onSubmit={submit}>
                <div>
                    <InputLabel htmlFor="name" value="Name" />

                    <TextInput
                        id="name"
                        name="name"
                        value={data.name}
                        className="mt-1 block w-full"
                        autoComplete="name"
                        isFocused={true}
                        onChange={(e) => setData('name', e.target.value)}
                        required
                    />

                    <InputError message={errors.name} className="mt-2" />
                </div>

                <div className="mt-4">
                    <InputLabel htmlFor="email" value="Email" />

                    <TextInput
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        className="mt-1 block w-full"
                        autoComplete="username"
                        onChange={(e) => setData('email', e.target.value)}
                        required
                    />

                    <InputError message={errors.email} className="mt-2" />
                </div>

                <div className="mt-4">
                    <InputLabel htmlFor="password" value="Password" />

                    <TextInput
                        id="password"
                        type="password"
                        name="password"
                        value={data.password}
                        className="mt-1 block w-full"
                        autoComplete="new-password"
                        onChange={(e) => setData('password', e.target.value)}
                        required
                    />

                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div className="mt-4">
                    <InputLabel
                        htmlFor="password_confirmation"
                        value="Confirm Password"
                    />

                    <TextInput
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        value={data.password_confirmation}
                        className="mt-1 block w-full"
                        autoComplete="new-password"
                        onChange={(e) =>
                            setData('password_confirmation', e.target.value)
                        }
                        required
                    />

                    <InputError
                        message={errors.password_confirmation}
                        className="mt-2"
                    />
                </div>

                <div className="mt-4 flex items-center justify-end">
                    <Link
                        href={route('login')}
                        className="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Already registered?
                    </Link>

                    <PrimaryButton className="ms-4" disabled={processing}>
                        Register
                    </PrimaryButton>
                </div>
            </form> */}

            <Head title="Register" />

            <form className="space-y-4 " onSubmit={submit}>
                <div className="mt-4 grid grid-cols-2  gap-4 items-center ">
                    {/* Name */}
                    <div className="mt-4">
                        <InputLabel htmlFor="name" value="Name" />
                        <TextInput
                            id="name"
                            name="name"
                            value={data.name}
                            className="mt-1 block w-full"
                            autoComplete="name"
                            isFocused={true}
                            onChange={(e) => setData("name", e.target.value)}
                            required
                        />
                        <InputError message={errors.name} className="mt-2" />
                    </div>

                    {/* Mobile */}
                    <div className="mt-4">
                        <InputLabel htmlFor="mobile" value="Mobile" />
                        <input
                            type="number"
                            id="mobile"
                            name="mobile"
                            value={data.mobile}
                            className="mt-1 block w-full"
                            onChange={(e) => setData("mobile", e.target.value)}
                        />
                        <InputError message={errors.mobile} className="mt-2" />
                    </div>
                    {/* Telephone */}
                    <div className="mt-4">
                        <InputLabel htmlFor="tel" value="Telephone" />
                        <input
                            type="number"
                            id="tel"
                            name="tel"
                            value={data.tel}
                            className="mt-1 block w-full"
                            onChange={(e) => setData("tel", e.target.value)}
                        />
                        <InputError message={errors.tel} className="mt-2" />
                    </div>
                    {/* Email */}
                    <div className="mt-4">
                        <InputLabel htmlFor="email" value="Email" />
                        <TextInput
                            id="email"
                            type="email"
                            name="email"
                            value={data.email}
                            className="mt-1 block w-full"
                            autoComplete="username"
                            onChange={(e) => setData("email", e.target.value)}
                            required
                        />
                        <InputError message={errors.email} className="mt-2" />
                    </div>
                    <div>
                        {/* Password */}
                        <div className="mt-4">
                            <InputLabel htmlFor="password" value="Password" />
                            <TextInput
                                id="password"
                                type="password"
                                name="password"
                                value={data.password}
                                className="mt-1 block w-full"
                                autoComplete="new-password"
                                onChange={(e) =>
                                    setData("password", e.target.value)
                                }
                                required
                            />
                            <InputError
                                message={errors.password}
                                className="mt-2"
                            />
                        </div>

                        {/* Confirm Password */}
                        <div className="mt-4">
                            <InputLabel
                                htmlFor="password_confirmation"
                                value="Confirm Password"
                            />
                            <TextInput
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                value={data.password_confirmation}
                                className="mt-1 block w-full"
                                autoComplete="new-password"
                                onChange={(e) =>
                                    setData(
                                        "password_confirmation",
                                        e.target.value,
                                    )
                                }
                                required
                            />
                            <InputError
                                message={errors.password_confirmation}
                                className="mt-2"
                            />
                        </div>
                    </div>

                    {/* Professional Title */}
                    <div className="mt-4">
                        <InputLabel
                            htmlFor="prof_tittle"
                            value="Professional Title"
                        />
                        <TextInput
                            id="prof_tittle"
                            name="prof_tittle"
                            value={data.prof_tittle}
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("prof_tittle", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.prof_tittle}
                            className="mt-2"
                        />
                    </div>

                    {/* Clinic Name */}
                    <div className="mt-4">
                        <InputLabel htmlFor="clinic_name" value="Clinic Name" />
                        <TextInput
                            id="clinic_name"
                            name="clinic_name"
                            value={data.clinic_name}
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("clinic_name", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.clinic_name}
                            className="mt-2"
                        />
                    </div>

                    {/* Clinic Address */}
                    <div className="mt-4">
                        <InputLabel
                            htmlFor="clinic_address"
                            value="Clinic Address"
                        />
                        <TextInput
                            id="clinic_address"
                            name="clinic_address"
                            value={data.clinic_address}
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("clinic_address", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.clinic_address}
                            className="mt-2"
                        />
                    </div>

                    {/* Clinic Contact */}
                    <div className="mt-4">
                        <InputLabel
                            htmlFor="clinic_contact"
                            value="Clinic Contact"
                        />
                        <input
                            type="number"
                            id="clinic_contact"
                            name="clinic_contact"
                            value={data.clinic_contact}
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("clinic_contact", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.clinic_contact}
                            className="mt-2"
                        />
                    </div>

                    {/* WhatsApp */}
                    <div className="mt-4">
                        <InputLabel htmlFor="whatsapp" value="WhatsApp" />
                        <input
                            type="number"
                            id="whatsapp"
                            name="whatsapp"
                            value={data.whatsapp}
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("whatsapp", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.whatsapp}
                            className="mt-2"
                        />
                    </div>

                    {/* Clinic Slogan */}
                    <div className="mt-4">
                        <InputLabel
                            htmlFor="clinic_slogan"
                            value="Clinic Slogan"
                        />
                        <TextInput
                            id="clinic_slogan"
                            name="clinic_slogan"
                            value={data.clinic_slogan}
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("clinic_slogan", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.clinic_slogan}
                            className="mt-2"
                        />
                    </div>

                    {/* Clinic Logo Path */}
                    <div>
                        <InputLabel
                            htmlFor="clinic_logo_path"
                            value="Clinic Logo"
                        />
                        <input
                            type="file"
                            id="clinic_logo_path"
                            name="clinic_logo_path"
                            accept="image/*"
                            className="mt-1 block w-full"
                            onChange={(e) =>
                                setData("clinic_logo_path", e.target.files[0])
                            }
                        />
                        <InputError
                            className="mt-2"
                            message={errors.clinic_logo_path}
                        />
                    </div>
                </div>

                <div className=" grid grid-cols-2 sm:grid-cols-4 gap-2">
                    {/* Page Background Color */}
                    <div className="flex flex-col justify-between items-center  p-2 text-center">
                        <InputLabel
                            htmlFor="page_bkg_clr"
                            value="Page Background Color"
                        />
                        <input
                            type="color"
                            id="page_bkg_clr"
                            name="page_bkg_clr"
                            value={data.page_bkg_clr}
                            className="w-16 h-10 cursor-pointer "
                            onChange={(e) =>
                                setData("page_bkg_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.page_bkg_clr}
                            className="mt-2"
                        />
                    </div>

                    {/* Text Color */}
                    <div className="flex flex-col justify-between items-center  p-2  text-center">
                        <InputLabel htmlFor="text_clr" value="Text Color" />
                        <input
                            type="color"
                            id="text_clr"
                            name="text_clr"
                            value={data.text_clr}
                            className="w-16 h-10 cursor-pointer"
                            onChange={(e) =>
                                setData("text_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.text_clr}
                            className="mt-2"
                        />
                    </div>

                    {/* Card Background Color */}
                    <div className="flex flex-col justify-between items-center  p-2 text-center">
                        <InputLabel
                            htmlFor="card_bkg_clr"
                            value="Card Background Color"
                        />
                        <input
                            type="color"
                            id="card_bkg_clr"
                            name="card_bkg_clr"
                            value={data.card_bkg_clr}
                            className="w-16 h-10 cursor-pointer"
                            onChange={(e) =>
                                setData("card_bkg_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.card_bkg_clr}
                            className="mt-2"
                        />
                    </div>

                    {/* Header Background Color */}
                    <div className="flex flex-col justify-between items-center  p-2 text-center">
                        <InputLabel
                            htmlFor="hdr_bkg_clr"
                            value="Header Background Color"
                        />
                        <input
                            type="color"
                            id="hdr_bkg_clr"
                            name="hdr_bkg_clr"
                            value={data.hdr_bkg_clr}
                            className="w-16 h-10 cursor-pointer"
                            onChange={(e) =>
                                setData("hdr_bkg_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.hdr_bkg_clr}
                            className="mt-2"
                        />
                    </div>

                    {/* Header Text Color */}
                    <div className="flex flex-col justify-between items-center  p-2  text-center">
                        <InputLabel
                            htmlFor="hdr_text_clr"
                            value="Header Text Color"
                        />
                        <input
                            type="color"
                            id="hdr_text_clr"
                            name="hdr_text_clr"
                            value={data.hdr_text_clr}
                            className="w-16 h-10 cursor-pointer"
                            onChange={(e) =>
                                setData("hdr_text_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.hdr_text_clr}
                            className="mt-2"
                        />
                    </div>

                    {/* Footer Background Color */}
                    <div className="flex flex-col justify-between items-center  p-2 text-center">
                        <InputLabel
                            htmlFor="footer_bkg_clr"
                            value="Footer Background Color"
                        />
                        <input
                            type="color"
                            id="footer_bkg_clr"
                            name="footer_bkg_clr"
                            value={data.footer_bkg_clr}
                            className="w-16 h-10 cursor-pointer"
                            onChange={(e) =>
                                setData("footer_bkg_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.footer_bkg_clr}
                            className="mt-2"
                        />
                    </div>

                    {/* Footer Text Color */}
                    <div className="flex flex-col justify-between items-center p-2  text-center">
                        <InputLabel
                            htmlFor="footer_text_clr"
                            value="Footer Text Color"
                        />
                        <input
                            type="color"
                            id="footer_text_clr"
                            name="footer_text_clr"
                            value={data.footer_text_clr}
                            className="w-16 h-10 cursor-pointer"
                            onChange={(e) =>
                                setData("footer_text_clr", e.target.value)
                            }
                        />
                        <InputError
                            message={errors.footer_text_clr}
                            className="mt-2"
                        />
                    </div>
                </div>

                {/* Submit */}
                <div className="mt-6 flex items-center justify-end">
                    <Link
                        href={route("login")}
                        className="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Already registered?
                    </Link>

                    <PrimaryButton className="ms-4" disabled={processing}>
                        Register
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
