

export default function Footer() {
    return (
        <footer className="sticky bottom-0 w-full z-50 flex flex-col items-center justify-between mx-auto py-6 sm:px-6 lg:px-8 sm:flex-row bg-background-4">
            <span className=" text-sm text-text-3 font-semibold sm:text-center ">
                All Rights Reserved A-M-Z ©2025{" "}
            </span>
            <ul className="flex justify-center items-center  text-sm font-medium text-text-3  ">
                <li>
                    <button
                        type="button"
                        data-dropdown-toggle="contact-dropdown"
                        className="border-none focus:outline-none active:outline-none px-2 mr-1  "
                    >
                        <span className="">A-M-Z Contacts</span>
                    </button>

                    <div
                        className="hidden overflow-hidden z-50 my-4 max-w-sm text-base list-none bg-white rounded divide-y divide-gray-100 shadow-lg dark:divide-gray-600 dark:bg-gray-700"
                        id="contact-dropdown"
                    >
                        <div className="block py-2 px-4 text-base font-medium text-left text-text-2 bg-cyan-100 dark:bg-gray-700 dark:text-white">
                            <p>A-M-Z is Web-development Company.</p>
                            <p>
                                We provide the best quality products for our
                                customers.
                            </p>
                            <p>you can contact us on :</p>
                            <p>
                                Email:{" "}
                                <span className="text-blue-600">
                                    phahmed2004@yahoo.com
                                </span>
                            </p>
                            <p>
                                Mobile No:{" "}
                                <span className="text-blue-600">
                                    01007829920
                                </span>{" "}
                            </p>
                        </div>
                    </div>
                </li>
            </ul>
        </footer>
    );
}
