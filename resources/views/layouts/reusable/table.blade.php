<link rel="stylesheet" href="{{ asset('css/table.css') }}">
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>images</th>
                <th>radio</th>
                <th>asdsa</th>
                <th>sdsaas</th>
                <th>
                    <div class="table-content">
                        <div class="header-text">
                            SKU
                        </div>
                        <div class="filter-arrow">
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <polygon points="8,4 2,12 14,12" fill="gray" stroke="gray" stroke-width="1" />
                            </svg>
                            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                <polygon points="8,11 2,4 14,4" fill="gray" stroke="gray" stroke-width="1" />
                            </svg>
                        </div>
                    </div>
                </th>
                <th>quantity</th>
                <th>action</th>
                <th>switch</th>
                <th>icon</th>
                <th>textarea</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td data-label="images">
                    <img class="table-image" src="{{ asset('images/assets/banner-bed.jpg') }}" alt="">
                    <img class="table-image" src="{{ asset('images/assets/banner-bed.jpg') }}" alt="">
                    <img class="table-image" src="{{ asset('images/assets/banner-bed.jpg') }}" alt="">
                </td>
                <td data-label="radio"><input class="checklist" type="radio"></td>
                <td data-label="asdsa">ads</td>
                <td data-label="sdsaas">sAAS</td>
                <td data-label="asdasdass">sadads</td>
                <td class="quantity" data-label="quantity"><input type="number"></td>
                <td data-label="action">
                    <button class="action-button">Edit</button>
                    <button class="action-button">Delete</button>
                </td>
                <td data-label="switch">
                    <label class="switch">
                        <input type="checkbox">
                        <span class="slider"></span>
                    </label>
                </td>
                <td data-label="icon">
                    <svg class="action-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                        <path
                            d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                    </svg>
                    <svg class="action-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                        <path
                            d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5H9v-.5a.5.5 0 0 1 .5-.5H10v-.5a.5.5 0 0 1 .5-.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                    </svg>
                </td>
                <td>
                    <textarea name="das" id="sad"></textarea>
                </td>
            </tr>
        </tbody>
    </table>
</div>
