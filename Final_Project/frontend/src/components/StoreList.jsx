import { useEffect, useState } from 'react';

function StoreList({ setSelectedStore }) {
    const [stores, setStores] = useState([]);
    const [newStore, setNewStore] = useState('');

    useEffect(() => {
        loadStores();
    }, []);

    function loadStores() {
        fetch('http://localhost:5080/Final_Project/backend/api/stores')
            .then(response => response.json())
            .then(data => {
                setStores(data);
            })
            .catch(error => {
                console.error('Error loading stores:', error);
            });
    }

    function addStore(event) {
        event.preventDefault();

        if (newStore.trim() === '') {
            return;
        }

        fetch('http://localhost:5080/Final_Project/backend/api/stores', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                name: newStore
            })
        })
            .then(response => response.json())
            .then(data => {
                console.log('Store added:', data);

                setNewStore('');
                loadStores();
            })
            .catch(error => {
                console.error('Error adding store:', error);
            });
    }

    function deleteStore(id) {
        fetch(`http://localhost:5080/Final_Project/backend/api/stores/${id}`, {
            method: 'DELETE'
        })
            .then(response => response.json())
            .then(data => {
                console.log('Store deleted:', data);

                loadStores();
            })
            .catch(error => {
                console.error('Error deleting store:', error);
            });
    }

    return (
        <div className='card shadow-sm'>
            <div className='card-header'>
            <h2 className='h4 mb-0'>Stores</h2>
            </div>

        <div className='card-body'>
            <form onSubmit={addStore} className='mb-3'>
                <div className='input-group'>
                <input type="text" className='form-control' value={newStore} onChange={(event) => setNewStore(event.target.value)} placeholder="Store name"/>

                <button type="submit" className='btn btn-primary'>
                    Add Store
                </button>
                </div>
            </form>


            <ul className="list-group">
                {stores.map(store => (<li key={store.id} className='list-group-item d-flex justify-content-between align-items-center'>
        <button onClick={() => setSelectedStore(store)} className='btn btn-link text-decoration-none'>
            {store.name}
        </button>

        <button onClick={() => deleteStore(store.id)} className='btn btn-outline-danger btn-sm'>
            Delete
        </button>
                    </li>
                ))}
            </ul>
        </div>
    </div>
    );
}

export default StoreList;