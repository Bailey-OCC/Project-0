import { useState } from 'react'
import './App.css'
import StoreList from './components/StoreList';

function App() {
    return (
        <div>
            <h1>Shopping List</h1>

            <StoreList />
        </div>
    );
}

export default App
