import { useEffect, useState } from 'react';

function StoreList() {
    const [stores, setStores] = useState([]);
    const [newStore, setNewStore] = useState('');
    const [selectedStore, setSelectedStore] = useState(null);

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
        <div>
            <h2>Stores</h2>

            <form onSubmit={addStore}>
                <input type="text" value={newStore} onChange={(event) => setNewStore(event.target.value)} placeholder="Store name"/>

                <button type="submit">
                    Add Store
                </button>
            </form>


            <ul>
                {stores.map(store => (<li key={store.id}>
        <button onClick={() => setSelectedStore(store)}>
            {store.name}
        </button>

        <button onClick={() => deleteStore(store.id)}>
            Delete
        </button>
                    </li>
                ))}
            </ul>
        </div>
    );
}

export default StoreList;