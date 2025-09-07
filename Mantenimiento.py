import pandas as pd
import numpy as np
import matplotlib.pyplot as plt
import seaborn as sns
import sys
import json
import warnings

from sklearn.model_selection import train_test_split, GridSearchCV
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix, roc_curve, roc_auc_score
from sklearn.preprocessing import OneHotEncoder, StandardScaler
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from datetime import datetime


warnings.filterwarnings("ignore", message="Parsing dates in.*")

# 1. Cargar datos
df = pd.read_csv("C:\\Users\\PERCY\\Desktop\\Machine learning\\Datageneral.csv", sep=';', encoding='latin-1', low_memory=False)

# 2. Procesar fecha y calcular antigüedad
df['FECHA'] = pd.to_datetime(df['FECHA'], errors='coerce')
min_date = df['FECHA'].min()
df['ANTIGUEDAD_DIAS'] = (df['FECHA'] - min_date).dt.days

# 3. Definir variable objetivo e invertirla: ahora 1 = Falla, 0 = No Falla
y = 1 - df['FALLA']
X = df.drop(columns=['FALLA', 'FECHA'])

# 4. Seleccionar columnas
categorical_features = X.select_dtypes(include='object').columns.tolist()
numerical_features = X.select_dtypes(exclude='object').columns.tolist()

# 5. Preprocesamiento
preprocessor = ColumnTransformer(transformers=[
    ('cat', OneHotEncoder(handle_unknown='ignore'), categorical_features),
    ('num', StandardScaler(), numerical_features)
])

# 6. Pipeline
pipeline = Pipeline(steps=[
    ('preprocessor', preprocessor),
    ('classifier', RandomForestClassifier(random_state=42, class_weight='balanced'))
])

# 7. Dividir datos
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.3, random_state=42, stratify=y)


# 8. Hiperparámetros
param_grid = {
    'classifier__n_estimators': [200, 500],
    'classifier__max_depth': [5, 10, None],
    'classifier__min_samples_split': [2, 5]
}
grid = GridSearchCV(pipeline, param_grid=param_grid, scoring='roc_auc', cv=3, n_jobs=-1)
grid.fit(X_train, y_train)

# 9. Evaluación
best_model = grid.best_estimator_
y_pred = best_model.predict(X_test)
y_proba = best_model.predict_proba(X_test)[:, 1]


# 13. Importancia de características
feature_names = grid.best_estimator_.named_steps['preprocessor'].get_feature_names_out()
importances = grid.best_estimator_.named_steps['classifier'].feature_importances_
importance_series = pd.Series(importances, index=feature_names).sort_values(ascending=False)

# Verificar que se recibieron los argumentos
if len(sys.argv) < 13:
    print(json.dumps(["Error: Faltan argumentos"]))
    sys.exit(1)

# Capturar argumentos
tramo = sys.argv[1]
direccion = sys.argv[2]
altura = float(sys.argv[3])
distancia = float(sys.argv[4])
herraje = int(sys.argv[5])
collarin = int(sys.argv[6])
tipo_elemento = sys.argv[7]
estructura = sys.argv[8]
estado_estructura = sys.argv[9]
material = sys.argv[10]
nivel_tension = sys.argv[11]
estado_herraje = sys.argv[12]
# distrito = sys.argv[13]


# Crear el DataFrame de prueba (ajusta si hay más columnas)
prueba_data = pd.DataFrame([{
    'TRAMO': tramo,
    'DIRECCION': direccion,
    'DISTRITO': 'Lima sur',
    'ALTURA': altura,
    'TIPO DE ELEMENTO': tipo_elemento,
    'ESTRUCTURA': estructura,
    'MATERIAL DE APOYO': material,
    'NIVEL DE TENSIÓN': nivel_tension,
    'ESTADO DE ESTRUCTURA': estado_estructura,
    'CANTIDAD HERRAJE RETENCION': herraje,
    'ESTADO HERRAJE RETENCION': estado_herraje,
    'CANTIDAD COLLARIN / ABRAZADERA': collarin,
    'ESTADO COLLARIN / ABRAZADERA': 'BUENO',
    'DISTANCIA': distancia, 
    'coordenada_lat': -76.12836, 
    'coordenada_lng': -13.419931, 
    'Gasto': 8,
    'ANTIGUEDAD_DIAS': (datetime.now() - min_date).days,
}])

# Asegurar orden de columnas
prueba_data = prueba_data[X_train.columns]

# Predecir
proba = best_model.predict_proba(prueba_data)[0][1]

# Clasificación de riesgo
if proba <= 0.3:
    resultado = "No Falla"
    riesgo = "Bajo"
elif 0.3 < proba <= 0.7:
    resultado = "Riesgo de Falla"
    riesgo = "Medio"
else:
    resultado = "Falla"
    riesgo = "Alto"

# Retornar en formato JSON (para ser capturado por Laravel)
# print(json.dumps([resultado, riesgo, round(proba * 100, 2)]))

resultados = [
    resultado,
    riesgo,
    round(proba * 100, 2),
]

# ------------------ MODELO DE REGRESIÓN PARA GASTO ------------------ #
import pandas as pd
import numpy as np
import json
from datetime import datetime
from xgboost import XGBRegressor
from sklearn.preprocessing import MinMaxScaler
from sklearn.compose import ColumnTransformer
from sklearn.pipeline import Pipeline
from sklearn.model_selection import GridSearchCV

# 🔹 Crear el DataFrame de prueba
prueba_gasto = pd.DataFrame([{
    'ALTURA': altura,
    'DISTANCIA': distancia,
    'FALLA': 1 if resultado == "Falla" else 0,
    'coordenada_lat': -76.12836,
    'AÑO': datetime.now().year,
    'MES': datetime.now().month,
    'Altura_x_Distancia': altura * distancia
}])

# 🔹 Cargar dataset original
df_gasto = pd.read_csv("C:\\Users\\PERCY\\Desktop\\Machine learning\\Datageneral.csv", sep=';', encoding='latin-1', low_memory=False)
df_gasto['FECHA'] = pd.to_datetime(df_gasto['FECHA'], errors='coerce')
df_gasto['AÑO'] = df_gasto['FECHA'].dt.year
df_gasto['MES'] = df_gasto['FECHA'].dt.month
df_gasto['DIA'] = df_gasto['FECHA'].dt.day

# 🔹 Eliminar columnas innecesarias
df_gasto = df_gasto.drop(columns=[
    'FECHA', 'DIRECCION', 'DISTRITO', 'TIPO DE ELEMENTO',
    'ESTRUCTURA', 'MATERIAL DE APOYO', 'NIVEL DE TENSIÓN',
    'ESTADO DE ESTRUCTURA', 'CANTIDAD HERRAJE RETENCION',
    'ESTADO HERRAJE RETENCION'
])

# 🔹 Limpieza y transformación
df_gasto = df_gasto.dropna()
df_gasto['Log_Gasto'] = np.log1p(df_gasto['Gasto'])
df_gasto['Altura_x_Distancia'] = df_gasto['ALTURA'] * df_gasto['DISTANCIA']

# 🔹 Variables predictoras y objetivo
X_gasto = df_gasto[['ALTURA', 'DISTANCIA', 'FALLA', 'coordenada_lat', 'AÑO', 'MES', 'Altura_x_Distancia']]
y_gasto = df_gasto['Log_Gasto']

# 🔹 Preprocesador (escalador)
preprocessor_gasto = ColumnTransformer([
    ('num', MinMaxScaler(), X_gasto.columns)
])

# 🔹 Pipeline con XGBoost
pipeline_gasto = Pipeline(steps=[
    ('preprocessor', preprocessor_gasto),
    ('regressor', XGBRegressor(random_state=42))
])

# 🔹 Hiperparámetros
param_grid_gasto = {
    'regressor__n_estimators': [100],
    'regressor__max_depth': [6],
    'regressor__learning_rate': [0.1]
}

# 🔹 Entrenar modelo con validación cruzada
grid_gasto = GridSearchCV(pipeline_gasto, param_grid=param_grid_gasto, cv=3, scoring='r2', n_jobs=-1)
grid_gasto.fit(X_gasto, y_gasto)

# 🔹 Predecir con el mejor modelo
# log_gasto_pred = grid_gasto.predict(prueba_gasto)[0]
# gasto_estimado = round(np.expm1(log_gasto_pred), 2) 

# 🔹 Predecir gasto solo si hay falla

# 🔹 Si es Falla, el gasto predicho es 0.0. En los demás casos se predice normalmente.
if resultado == "No Falla":
    gasto_estimado = 0.0
else:
    log_gasto_pred = grid_gasto.predict(prueba_gasto)[0]
    gasto_estimado = round(np.expm1(log_gasto_pred), 2)  # Invertir log y redondear

# 🔹 Añadir a resultados (asegurar tipo compatible con JSON)
resultados.append(float(gasto_estimado))

# 🔹 Imprimir en JSON
print(json.dumps(resultados))
