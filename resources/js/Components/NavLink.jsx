import { Link } from '@inertiajs/react';

export default function NavLink({
    active = false,
    className = '',
    children,
    ...props
}) {
    return (
        <Link
            {...props}
            className={
                'inline-flex items-center border-b-2 px-1 pt-1 text-sm sm:text-lg font-medium leading-5 transition duration-150 ease-in-out focus:outline-none ' +
                (active
                    ? 'border-indigo-400 text-text-1 focus:border-indigo-700'
                    : 'border-transparent text-text-2 hover:border-text-1 hover:text-text-1 focus:border-text-1 focus:text-text-1') +
                className
            }
        >
            {children}
        </Link>
    );
}
