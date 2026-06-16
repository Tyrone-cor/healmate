import type { SVGAttributes } from 'react';

export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg
            {...props}
            viewBox="0 0 64 64"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path
                d="M32 14.5C27.8 8.9 18.6 9.8 15.2 17.2C11.2 25.9 17.4 34.6 32 46.5C46.6 34.6 52.8 25.9 48.8 17.2C45.4 9.8 36.2 8.9 32 14.5Z"
                fill="none"
                stroke="currentColor"
                strokeLinejoin="round"
                strokeWidth="5"
            />
            <path
                d="M32 23.5V37.5M25 30.5H39"
                fill="none"
                stroke="currentColor"
                strokeLinecap="round"
                strokeWidth="5"
            />
            <path
                d="M15 47.5C19.3 52.1 25.2 54.5 32 54.5C38.8 54.5 44.7 52.1 49 47.5"
                fill="none"
                stroke="currentColor"
                strokeLinecap="round"
                strokeWidth="5"
            />
        </svg>
    );
}
