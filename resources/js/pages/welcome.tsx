import { useCallback, useState } from 'react';

export default function Welcome() {
    const [count, setCount] = useState(0);

    const increment = useCallback(() => {
        setCount((prv) => prv + 1);
    }, []);

    return (
        <div>
            <p>Hello there, here is: {count}</p>
            <button style={{ cursor: 'pointer' }} onClick={increment}>
                increment
            </button>
        </div>
    );
}
