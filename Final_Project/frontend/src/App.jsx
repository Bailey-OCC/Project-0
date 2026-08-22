import { useState } from 'react';
import './App.css';
import StoreList from './components/StoreList';
import ShoppingList from './components/ShoppingList';

function App() {
    const [selectedStore, setSelectedStore] = useState(null);

    return (
        <div className="container py-4">
            <h1 className='text-center mb-4'>Shopping List</h1>

            <div className="row g-4">
                <div className='col-md-4'>
                <StoreList
                    setSelectedStore={setSelectedStore}
                /></div>

            <div className='col-md-8'>
                <ShoppingList
                    store={selectedStore}
                />
                </div>
            </div>
        </div>
    );
}

export default App;
