import { useEffect, useState } from 'react';
import ItemList from './ItemList';

function ItemList({ store }) {
    const [items, setItems] = useState([]);

    useEffect(() => {
        if (!store) {
            setItems([]);
            return;
        }

        fetch(
            `http://localhost:5080/Final_Project/backend/api/stores/${store.id}/items`
        )
            .then(response => response.json())
            .then(data => {
                setItems(data);
            })
            .catch(error => {
                console.error('Error loading items:', error);
            });
    }, [store]);

    if (!store) {
        return (
            <div>
                <h2>Shopping List</h2>
                <p>Select a store to view its shopping list.</p>
            </div>
        );
    }

    return (
        <div>
            <h2>{store.name} Shopping List</h2>

            <ul>
                {items.map(item => (
                    <li key={item.id}>
                        {item.name} - Quantity: {item.quantity}
                    </li>
                ))}
            </ul>
            <ItemList store={selectedStore} />
        </div>
    );
}

export default ItemList;