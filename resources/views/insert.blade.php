@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card border-success shadow-sm">
                <div class="card-header bg-success text-white py-3">
                    <h2 class="card-title text-center mb-0">Заполните форму</h2>
                </div>
                
                <div class="card-body p-4">
                    
                    <form>
                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Личные данные</h5>
                            
                            <div class="mb-3">
                                <input type="text" id="fio" name="fio" class="form-control" required placeholder="ФИО">
                            </div>
                            <div class="mb-3">
                                <label for="birth_date" class="form-label text-muted small mb-1">Дата рождения</label>
                                <input type="date" id="birth_date" name="birth_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" id="birth_place" name="birth_place" class="form-control" required placeholder="Место рождения">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="citizenship" name="citizenship" class="form-control" required placeholder="Гражданство">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="marital_status" name="marital_status" class="form-control" required placeholder="Семейное положение">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="job_place" name="job_place" class="form-control" required placeholder="Место работы">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="position" name="position" class="form-control" required placeholder="Должность">
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Паспортные данные</h5>

                            <div class="mb-3">
                                <input type="text" id="doc_type" name="doc_type" class="form-control" required placeholder="Вид документа">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="passport_series" name="passport_series" class="form-control" required placeholder="Серия">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="passport_number" name="passport_number" class="form-control" required placeholder="Номер">
                            </div>
                            <div class="mb-3">
                                <label for="issue_date" class="form-label text-muted small mb-1">Дата выдачи</label>
                                <input type="date" id="issue_date" name="issue_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" id="issued_by" name="issued_by" class="form-control" required placeholder="Кем выдан">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="department_code" name="department_code" class="form-control" required placeholder="Код подразделения">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Адрес и контакты</h5>

                            <div class="mb-3">
                                <input type="text" id="reg_address" name="reg_address" class="form-control" required placeholder="Адрес регистрации">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="fact_address" name="fact_address" class="form-control" required placeholder="Фактический адрес">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="phone" name="phone" class="form-control" required placeholder="Телефон">
                            </div>
                            <div class="mb-3">
                                <input type="email" id="email" name="email" class="form-control" required placeholder="Почта">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Идентификационные номера</h5>

                            <div class="mb-3">
                                <input type="number" id="inn" name="inn" class="form-control" required placeholder="ИНН">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="snils" name="snils" class="form-control" required placeholder="СНИЛС">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Финансы</h5>

                            <div class="mb-3">
                                <input type="number" id="salary" name="salary" class="form-control" required placeholder="Зарплата(руб.)">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="other_income" name="other_income" class="form-control" required placeholder="Прочие доходы">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="mandatory_payments" name="mandatory_payments" class="form-control" required placeholder="Обязательные платежи(руб.)">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Кредитная история</h5>

                            <div class="mb-3">
                                <input type="text" id="has_loans" name="has_loans" class="form-control" required placeholder="Есть ли предыдущие кредиты">
                            </div>
                            <div class="mb-3">
                                <label for="loan_issue_date" class="form-label text-muted small mb-1">Дата выдачи кредита</label>
                                <input type="date" id="loan_issue_date" name="loan_issue_date" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <input type="number" id="loan_term" name="loan_term" class="form-control" required placeholder="Срок(месяцы)">
                            </div>
                            <div class="mb-3">
                                <input type="number" id="loan_amount" name="loan_amount" class="form-control" required placeholder="Сумма">
                            </div>
                            <div class="mb-3">
                                <input type="text" id="bki" name="bki" class="form-control" required placeholder="БКИ">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="text-success border-bottom pb-2 mb-3">Имущество</h5>

                            <div class="mb-3">
                                <input type="text" id="property" name="property" class="form-control" required placeholder="Перечень собственности">
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5">Заполнить документы</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
