import { useEffect, useState } from 'react';

function ShoppingList({ store }) {
    const [items, setItems] = useState([]);
    const [newItem, setNewItem] = useState('');
    const [newQuantity, setNewQuantity] = useState(1);

    useEffect(() => {
        loadItems();
    }, [store]);

    function loadItems() {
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
    }

    function addItem(event) {
        event.preventDefault();

        if (!store || newItem.trim() === '') {
            return;
        }

        fetch(
            `http://localhost:5080/Final_Project/backend/api/stores/${store.id}/items`,
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    name: newItem,
                    quantity: Number(newQuantity)
                })
            }
        )
            .then(response => response.json())
            .then(data => {
                console.log('Item added:', data);

                setNewItem('');
                setNewQuantity(1);
                loadItems();
            })
            .catch(error => {
                console.error('Error adding item:', error);
            });
    }

    function deleteItem(id) {
        fetch(`http://localhost:5080/Final_Project/backend/api/items/${id}`, {
            method: 'DELETE'
        })
            .then(response => response.json())
            .then(data => {
                console.log('Item deleted:', data);

                loadItems();
            })
            .catch(error => {
                console.error('Error deleting item:', error);
            });
    }

    function updateItem(item, checked) {
    fetch(`http://localhost:5080/Final_Project/backend/api/items/${item.id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            checked: checked ? 1: 0,
            name: item.name,
            quantity: item.quantity
        })
    })
        .then(response => response.json())
        .then(data => {
            console.log('Item updated:', data);

            loadItems();
        })
        .catch(error => {
            console.error('Error updating item:', error);
        });
    }

    if (!store) {
        return (
            <div>
                <h2>Shopping List</h2>
                <p>Select a store to view its shopping list.</p>
            </div>
        );
    }

    return (
        <div className='card shadow-sm'>
        <div className='card-header'>
            <h2 className='h4 mb-0'>{store.name} Shopping List</h2>
            </div>

        <div className='card-body'>
            <form onSubmit={addItem} className='mb-4'>
                <div className='row g-2'>
                <div className='col'>
                <input type="text" className='form-control' value={newItem} onChange={(event) => setNewItem(event.target.value)} placeholder="Item name"/>
                </div>

                <div className='col-auto'>
                <input type="number" className='form-control' min="1" value={newQuantity} onChange={(event) => setNewQuantity(event.target.value)}/>
                </div>

                <div className='col-auto'>
                <button type="submit" className='btn btn=primary'>
                    Add Item
                </button>
                </div>
                </div>
            </form>

            <ul className='list-group'>
                {items.map(item => (
                    <li key={item.id} className='list-group-item d-flex justify-content-between align-items-center'>
                        <div>
                        <input className='form-check-input me-2' type='checkbox' checked={item.checked === 1 || item.checked === true}
                          onChange={(event) => updateItem(item, event.target.checked)}/>
                            <span className={item.checked ? 'text-decoration-line-through text-muted' : ''}>
                                {item.name}
                            </span>

                            <span className='ms-2 badge text-bg-secondary'>
                                {item.quantity}
                            </span>
                            </div>

                        <button className='btn btn-outline-danger btn-sm' onClick={() => deleteItem(item.id)}>
                            Delete
                        </button>
                    </li>
                ))}
            </ul>
            </div>
        </div>
    );
}

export default ShoppingList;